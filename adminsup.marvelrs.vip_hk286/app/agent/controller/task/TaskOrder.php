<?php

namespace app\agent\controller\task;

use app\common\controller\AgentController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="任务订单")
 */
class TaskOrder extends AgentController
{

    use \app\admin\traits\Curd;
    protected  $relationSearch = true;
    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\task\TaskOrder();
        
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
                ->withJoin(['user', 'usertask'], 'LEFT')
                ->where('user.agent_id', session('agent.id'))
                ->where($where)
                ->count();
            $list = $this->model
                ->withJoin(['user'=>['id', 'nickname', 'username'], 'usertask'=>['id', 'sn', 'name']], 'LEFT')
                ->where('user.agent_id', session('agent.id'))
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
        $this->assignconfig('u_task_id', $this->request->param('u_task_id/d'));
        $this->assignconfig('user_id', $this->request->param('user_id/d'));
        return $this->fetch();
    }


}