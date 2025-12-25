<?php

namespace app\agent\controller\order;

use app\common\controller\AgentController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="支付订单")
 */
class Order extends AgentController
{

    use \app\agent\traits\Curd;
    protected $relationSearch = true;
    protected $agentSearch = true;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\agent\model\order\Order();
        
        $this->assign('paytypeList', $this->model->getPaytypeList());
        $this->assignconfig('paytypeList', $this->model->getPaytypeList());

        $this->assign('statusList', $this->model->getStatusList());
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
}