<?php

namespace app\admin\controller\user;

use app\admin\model\order\OrderCash;
use app\admin\model\order\OrderTopup;
use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="资金明细")
 */
class UserMoneyLog extends AdminController
{

    use \app\admin\traits\Curd;

    protected $relationSearch = true;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\user\UserMoneyLog();

        $this->assignconfig('kindList', $this->model->getKindList());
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

        $topup = [
            'today' => OrderTopup::where('status', 'payed')->whereDay('pay_time')->order('id desc')->sum('order_price'),
            'month' => OrderTopup::where('status', 'payed')->whereMonth('pay_time')->order('id desc')->sum('order_price'),
            'total' => OrderTopup::where('status', 'payed')->order('id desc')->sum('order_price'),
        ];
        $cash = [
            'today' => OrderCash::where('status', 'traned')->whereDay('trans_time')->order('id desc')->sum('cash_price'),
            'month' => OrderCash::where('status', 'traned')->whereMonth('trans_time')->order('id desc')->sum('cash_price'),
            'total' => OrderCash::where('status', 'traned')->order('id desc')->sum('cash_price'),
        ];
        $this->assign('topup', $topup);
        $this->assign('cash', $cash);
        return $this->fetch();
    }
}