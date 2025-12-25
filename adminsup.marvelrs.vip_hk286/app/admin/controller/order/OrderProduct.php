<?php

namespace app\admin\controller\order;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;
use think\facade\Db;

/**
 * @ControllerAnnotation(title="产品订单")
 */
class OrderProduct extends AdminController
{

    use \app\admin\traits\Curd;

    protected $relationSearch = true;

    public function __construct(App $app)
    {
        parent::__construct($app);

        //$this->model = new \app\admin\model\order\OrderProduct();
        $this->model = new \app\admin\model\task\TaskOrder();

        // $paytypeList = $this->model->getPaytypeList();
        // $settleTypeList = $this->model->getSettleTypeList();
        // $statusList = $this->model->getStatusList();
        // $this->assignconfig('paytypeList', $paytypeList);
        // $this->assignconfig('settleTypeList', $settleTypeList);
        // $this->assignconfig('statusList', $statusList);

    }


    /**
     * @NodeAnotation(title="列表")
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            if (input('selectFields')) {
                return $this->selectList();
            }
            list($page, $limit, $where) = $this->buildTableParames();
            $count = $this->model
                ->withJoin(['user'], 'LEFT')
                ->where($where)
                ->count();
            $list = $this->model
                ->withJoin(['user'=>['id', 'nickname', 'username']], 'LEFT')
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
    public function edit($id)
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');
        if ($this->request->isPost()) {
            $yongjin_rate = $this->request->post('yongjin_rate');
            $row->yongjin_rate = $yongjin_rate;
            $row->save();
            $this->success('修改成功');
        }
        $this->assign('id', $id);
        $this->assign('row', $row);
        return $this->fetch();
    }
    public function dongjie($id)
    {
        $this->model->where('id',$id)->update(['status'=>3]);
        $this->success('操作成功');
    }
    public function jiedong($id)
    {
        $this->model->where('id',$id)->update(['status'=>1]);
        $this->success('操作成功');
    }
    public function jiesuan($id)
    {
        $order = Db::table('ea_task_order')->where('id',$id)->where('status',1)->find();
        if(!$order){
            $this->error('订单不存在');
        }
        if($order['liandan_status'] == 1){
            $this->error('联单订单不可强制完成');
        }
        $user = Db::table('ea_user')->where('id',$order['user_id'])->find();
        if($order['price']*$order['number']>$user['money']){
            $this->error('用户余额不足');
        }
        $level = Db::table('ea_user_level')->where('level',$user['level'])->find();
        $yongjin_rate = $level['earn_rate'];
        //判断是否使用订单中佣金比例
        if($order['yongjin_rate'] > 0){
            $yongjin_rate = $order['yongjin_rate'];
        }
        
        $recomLog = \app\api\model\UserRecomLog::where('user_id', $user['user_id'])->order('id desc')->find();
        $tuanduia = $data = Db::name('system_config')->where('name','tuanduia')->value('value');
        $tuanduib = $data = Db::name('system_config')->where('name','tuanduib')->value('value');
        $tuanduic = $data = Db::name('system_config')->where('name','tuanduic')->value('value');
        
        $finance= new \app\common\model\User();
        Db::name('task_order')->where('id',$id)->save(['status'=>2,'update_time'=>time()]);
        $finance->money(0-$order['price']*$order['number'], $order['user_id'], 'consume', 'consume', ['order_id'=>$id]);
        Db::name('user')->where('id', $order['user_id'])
                    ->inc('yongjin', $order['price']*$order['number']*($yongjin_rate/100))
                    ->update();
        $finance->money($order['price']*$order['number'], $order['user_id'], 'amountback', 'amountback', ['order_id'=>$id]);
                    $finance->money($order['price']*$order['number']*($yongjin_rate/100), $order['user_id'], 'order_earn', 'order_earn', ['order_id'=>$id]);
                    
        if($recomLog && $user['user_pid']){
            // 发放 一级佣金收益
                $finance->money($order['price']*$order['number']*($tuanduia/100), $user['user_pid'], 'First-tier commission income', 'commission1', ['order_id'=>$id, 'user_id'=>$order['user_id']]);

            if ($recomLog['user_ppid'] > 0) {
                // 发放 二级佣金收益
                $finance->money($order['price']*$order['number']*($tuanduib/100), $recomLog['user_ppid'], 'Secondary commission income', 'commission2', ['order_id'=>$id, 'order_earn_id'=>$order['user_id']]);
            }
            if ($recomLog['user_pppid'] > 0) {
                // 发放 三级佣金收益
                $finance->money($order['price']*$order['number']*($tuanduic/100), $recomLog['user_pppid'], 'Tertiary commission income', 'commission3', ['order_id'=>$id, 'order_earn_id'=>$order['user_id']]);
            }
        }
                    
        $this->success('操作成功');
    }
}