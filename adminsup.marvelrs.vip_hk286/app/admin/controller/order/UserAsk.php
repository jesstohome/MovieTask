<?php

namespace app\admin\controller\order;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use app\admin\model\task\TaskOrder;
use app\admin\model\product\Product;
use app\common\model\UserYuorder;
use think\App;

/**
 * @ControllerAnnotation(title="支付订单")
 */
class UserAsk extends AdminController
{

    use \app\admin\traits\Curd;
    protected $relationSearch = true;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\common\model\UserAsk();
        
    }

    /**
     * @NodeAnotation(title="列表")
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            list($page, $limit, $where) = $this->buildTableParames();
            $count = $this->model
                ->withJoin(['user'], 'LEFT')
                ->where($where)
                ->count();
            $list = $this->model
                ->withJoin(['user'=>['id', 'nickname', 'username','mobile']], 'LEFT')
                ->where($where)
                ->page($page, $limit)
                ->order($this->sort)
                ->select();
            foreach($list as $k=>$v){
                $list[$k]['cishu'] = TaskOrder::where('user_id',$v['user_id'])->count();
            }
            $data = [
                'code'  => 0,
                'msg'   => '',
                'count' => $count,
                'data'  => $list,
            ];
            return json($data);
        }
        return $this->fetch();
    }
    
    public function yuorder($id)
    {
        $row = [];
        empty($id) && $this->error('数据不存在');
        if ($this->request->isPost()) {
            $yunumber = $this->request->post('yunumber');
            $goods = $this->request->post('goods');
            $yongjin_rate = $this->request->post('yongjin_rate');
            
            foreach($goods as $k=>$v){
                $YuOrder = new UserYuorder;
                $YuOrder->user_id = $id;
                $YuOrder->goods_id = $v['goods_id'];
                $YuOrder->number = $v['number'];
                $YuOrder->yongjin_rate = $yongjin_rate;
                $YuOrder->counts = $yunumber;
                $YuOrder->status = 0;
                $YuOrder->create_time = time();
                $YuOrder->update_time = time();
                $YuOrder->save();
            }
            $this->success('提交成功');
        }
        
        $this->assign('user_id', $id);
        $this->assign('row', $row);
        return $this->fetch();
    }
    
    //取消请求
    public function quxiao($id)
    {
        $row = [];
        $user = $this->model->where('id',$id)->find();
        $user->status = 2;
        $user->save();
        $this->success('提交成功');
    }
    //自动派单请求确认
    public function autoconfirm($id)
    {
        $user = $this->model->where('id',$id)->find();
        $user->status = 1;
        $user->save();
        $this->success('提交成功');
    }
    
    public function diyorder($id)
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');
        if ($this->request->isPost()) {
            $ask_id = $this->request->post('ask_id');
            $goods = $this->request->post('goods');
            $yongjin_rate = $this->request->post('yongjin_rate');
            $user = $this->model->where('id',$ask_id)->find();
            foreach($goods as $k=>$v){
                $product = Product::where('id',$v['goods_id'])->find();
                $TaskOrder = new TaskOrder;
                $TaskOrder->user_id = $user['user_id'];
                $TaskOrder->sn_id = 'SN' . date('Ymd') . substr(uniqid(), 7);
                $TaskOrder->image = $product['image'];
                $TaskOrder->name = $product['title'];
                $TaskOrder->from = $v['goods_id'];
                $TaskOrder->price = $product['price'];
                $TaskOrder->yongjin_rate = $yongjin_rate;
                $TaskOrder->number = $v['number'];
                $TaskOrder->status = 1;
                $TaskOrder->order_type = 1;
                $TaskOrder->save();
            }
            $user->status = 1;
            $user->save();
            $this->success('提交成功');
        }
        $this->assign('row', $row);
        $this->assign('ask_id', $id);
        return $this->fetch();
    }
    
    //自动派单
    public function autoorder()
    {
        $id = $this->request->param('id');
        
        $user = $this->model->where('id',$id)->find();
        $userinfo = \app\admin\model\user\User::where('id', $user['user_id'])->find();
        $res = Product::where('level',$userinfo['level'])->orderRaw('rand()')->find();
        $TaskOrder = new TaskOrder;
        $TaskOrder->user_id = $user['user_id'];
        $TaskOrder->sn_id = 'SN' . date('Ymd') . substr(uniqid(), 7);
        $TaskOrder->image = $res['image'];
        $TaskOrder->name = $res['title'];
        $TaskOrder->from = $res['id'];
        $TaskOrder->price = $res['price'];
        $TaskOrder->number = 1;
        $TaskOrder->status = 1;
        $TaskOrder->order_type = 0;
        $user->status = 1;
        $user->save();
        $TaskOrder->save();
        $this->success('提交成功');
    }
}