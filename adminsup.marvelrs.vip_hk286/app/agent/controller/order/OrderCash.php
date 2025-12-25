<?php

namespace app\agent\controller\order;

use app\common\controller\AgentController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="提现订单")
 */
class OrderCash extends AgentController
{

    use \app\agent\traits\Curd;

    protected $relationSearch = true;
    protected $agentSearch = true;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\agent\model\order\OrderCash();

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


    /**
     * @NodeAnotation(title="详情")
     */
    public function detail($id)
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');
        if ($this->request->isPost()) {
            $state = $this->request->post('state/s');
            $reason = $this->request->post('reason/s');
            $agentName = (session('agent.name') ? session('agent.name') : session('agent.username')).'(ID:'.session('agent.id').')';

            try {
                $result = (new \app\common\model\OrderCash())->cashAgentAudit($id, $state, $reason, $agentName);
            } catch (\Exception $e) {
                $this->error('提交失败'.$e->getMessage());
            }
            $result ? $this->success('提交成功') : $this->error('提交失败');
        }
        $this->assign('row', $row);
        return $this->fetch();
    }
}