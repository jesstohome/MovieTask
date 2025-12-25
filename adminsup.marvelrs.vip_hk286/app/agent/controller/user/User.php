<?php

namespace app\agent\controller\user;

use app\common\controller\AgentController;
use app\admin\model\task\TaskUserTask;
use app\common\model\Agent;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;
use think\facade\Db;

/**
 * @ControllerAnnotation(title="会员")
 */
class User extends AgentController
{

    use \app\agent\traits\Curd;

    protected $relationSearch = true;
    protected $agentSearch = true;
    protected $userMoneyLogmodel = '';
    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\agent\model\user\User();
        $this->userMoneyLogmodel = new \app\admin\model\user\UserMoneyLog();
        $this->assignconfig('kindList', $this->userMoneyLogmodel->getKindList());
    }

    /**
     * @NodeAnotation(title="列表")
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            if (input('selectFields')) {
                if (!empty($this->request->post('keyword'))){
                    $this->selectWhere[] = ['username','like','%'.$this->request->post('keyword').'%'];
                }
                $this->selectWhere[] = ['agent_id', '=', session('agent.id')];
                return $this->selectList();
            }
            list($page, $limit, $where) = $this->buildTableParames();
            $count = $this->model
                ->withJoin(['puser'], 'LEFT')
                ->where($where)
                ->count();
            $list = $this->model
                ->withJoin(['puser'=>['id', 'nickname', 'username']], 'LEFT')
                ->where($where)
                ->page($page, $limit)
                ->order($this->sort)
                ->select()->each(function ($row) {
                    $taskFinishNums = TaskUserTask::where('user_id', $row->id)->where('status', 3)->order('id desc')->count();
                    $taskNums = TaskUserTask::where('user_id', $row->id)->where('status', 'in', [1,2,3])->order('id desc')->count();
                    $row->task_order = $taskFinishNums.'/'.$taskNums;
                    $row->tasking = TaskUserTask::where('user_id', $row->id)->where('status', 'in', [2, 3])->order('id desc')->value('name') ?: '-';
                });
            $money = $this->model
                ->withJoin(['puser'=>['id', 'nickname', 'username']], 'LEFT')
                ->where($where)
                ->sum('user.money');
            $data = [
                'code'  => 0,
                'msg'   => '',
                'count' => $count,
                'data'  => $list,
                'money' => $money,
            ];
            return json($data);
        }
        $this->assignconfig('user_pid', $this->request->param('user_pid/d'));
        return $this->fetch();
    }

    /**
     * @NodeAnotation(title="资金调整")
     */
    public function income($id='')
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');
        if ($this->request->isPost()) {
            $kind = $this->request->post('kind/s');
            $price = $this->request->post('price/f');
            $adminName = (session('agent.name') ? session('agent.name') : session('agent.username')).'(ID:'.session('agent.id').')';
            if ($price == 0) {
                $this->error('您输入的金额有误');
            }
            // 资金调整
            $result = $this->model->moneyAdjust($id, $kind, $price, session('agent.id'), $adminName);

            $result ? $this->success('提交成功') : $this->error('提交失败');
        }
        $this->assign('row', $row);
        return $this->fetch();
    }

    /**
     * @NodeAnotation(title="派发任务")
     */
    public function task($id='')
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('用户不存在');
        if ($this->request->isPost()) {
            $task_id = $this->request->post('task_id/d');

            try {
                $result = (new TaskUserTask())->save_data($row, $task_id);
            } catch (\Exception $e) {
                $this->error('提交失败：'.$e->getMessage());
            }
            $result ? $this->success('提交成功') : $this->error('提交失败');
        }
        $this->assign('row', $row);
        return $this->fetch();
    }

    /**
     * @NodeAnotation(title="账本")
     */
    public function ledger($id)
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');
        if ($this->request->isAjax()) {
            if (input('selectFields')) {
                return $this->selectList();
            }
            list($page, $limit, $where) = $this->buildTableParames();
            $count = $this->userMoneyLogmodel
                ->withJoin(['user_money_log.user'], 'LEFT')
                ->where('user_id',$id)
                ->where($where)
                ->count();
            $list = $this->userMoneyLogmodel
                ->withJoin(['user' => ['id', 'nickname', 'username']], 'LEFT')
                ->where('user_money_log.user_id',$id)
                ->where($where)
                ->page($page, $limit)
                ->order($this->sort)
                ->select();
            $data = [
                'code' => 0,
                'msg' => '',
                'count' => $count,
                'data' => $list,
            ];
            return json($data);
        }
        $this->assignconfig('user_id', $id);
        return $this->fetch();
    }

}