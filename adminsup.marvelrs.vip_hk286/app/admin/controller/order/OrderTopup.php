<?php

namespace app\admin\controller\order;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="充值订单")
 */
class OrderTopup extends AdminController
{

    use \app\admin\traits\Curd;

    protected $relationSearch = true;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\order\OrderTopup();

        $this->assignconfig('paytypeList', $this->model->getPaytypeList());
        $this->assignconfig('statusList', $this->model->getStatusList());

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
                ->withJoin(['user', 'puser'], 'LEFT')
                ->where($where)
                ->count();
            $list = $this->model
                ->withJoin(['user'=>['id', 'nickname', 'username','mobile'], 'puser'=>['id', 'nickname', 'username']], 'LEFT')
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


    /**
     * @NodeAnotation(title="列表")
     */
    public function payed($id)
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('订单不存在');

//        $orderPay = \app\common\model\Order::find($row->order_id);
//        empty($orderPay) && $this->error('尚未发起支付');

//        if ($orderPay->status != 'nopay') {
//            $this->success('订单已支付或取消');
//        }

        $OrderTopup = new \app\common\model\OrderTopup();
        $adminName = (session('admin.name') ? session('admin.name') : session('admin.username')).'(ID:'.session('admin.id').')';
        $OrderTopup->paySuccess($row->id, '', $row->order_price, null, ['memo'=>'后台手动通过', 'admin_name'=>$adminName]);

        $this->success('提交成功');
    }

    /**
     * @NodeAnotation(title="列表")
     */
    public function cancel($id)
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');

        $row->status = 'cancel';
        $row->save();

        $this->success('提交成功');
    }

}