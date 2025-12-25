<?php

namespace app\agent\controller\user;

use app\common\controller\AgentController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="订单收益")
 */
class OrderEarnLog extends AgentController
{

    use \app\agent\traits\Curd;

    protected $relationSearch = true;
    protected $agentSearch = true;
    
    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\agent\model\user\OrderEarnLog();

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
                ->withJoin(['user'=>['id', 'nickname', 'username'], 'puser'=>['id', 'nickname', 'username']], 'LEFT')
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