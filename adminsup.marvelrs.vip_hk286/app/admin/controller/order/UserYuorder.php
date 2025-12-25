<?php

namespace app\admin\controller\order;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use app\admin\model\task\TaskOrder;
use app\admin\model\product\Product;
use think\App;

/**
 * @ControllerAnnotation(title="支付订单")
 */
class UserYuorder extends AdminController
{

    use \app\admin\traits\Curd;
    protected $relationSearch = true;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\common\model\UserYuorder();
        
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
    public function liandan($id)
    {
        $row = [];
        empty($id) && $this->error('数据不存在');
        if ($this->request->isPost()) {
            $goods = $this->request->post('goods');
            $yongjin_rate = $this->request->post('yongjin_rate');
            $data = $this->model->where('id',$id)->find();
            foreach($goods as $k=>$v){
                $YuOrder = new \app\common\model\UserYuorder();
                $YuOrder->user_id = $data['user_id'];
                $YuOrder->goods_id = $v['goods_id'];
                $YuOrder->number = $v['number'];
                $YuOrder->yongjin_rate = $yongjin_rate;
                $YuOrder->counts = 1;
                $YuOrder->status = 0;
                $YuOrder->liandan_status = 1;
                $YuOrder->liandan_id = $data['id'];
                $YuOrder->create_time = time();
                $YuOrder->update_time = time();
                $YuOrder->save();
            }
            $data->liandan_status = 1;
            $data->save();
            $this->success('提交成功');
        }
        
        $this->assign('id', $id);
        $this->assign('row', $row);
        return $this->fetch();
    }
}