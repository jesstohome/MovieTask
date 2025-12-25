<?php

namespace app\admin\controller\user;

use app\admin\model\task\TaskUserTask;
use app\common\controller\AdminController;
use app\common\model\Agent;
use app\common\library\Auth;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;
use think\facade\Db;

/**
 * @ControllerAnnotation(title="会员")
 */
class User extends AdminController
{

    use \app\admin\traits\Curd;

    protected $relationSearch = true;
    protected $userMoneyLogmodel = '';
    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\user\User();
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
                return $this->selectList();
            }
            list($page, $limit, $where) = $this->buildTableParames();
//            if ($this->request->post('keyword')){
//                $where[] = ['user.usernamne','like','%'. $this->request->post('keyword') .'%'];
//            }
            $count = $this->model
                ->withJoin(['puser', 'agent'], 'LEFT')
                ->where($where)
                ->count();
            $list = $this->model
                ->withJoin(['puser'=>['id', 'nickname', 'username'], 'agent'=>['id', 'name', 'username']], 'LEFT')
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
                ->withJoin(['puser'=>['id', 'nickname', 'username'], 'agent'=>['id', 'name', 'username']], 'LEFT')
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
            $adminName = (session('admin.name') ? session('admin.name') : session('admin.username')).'(ID:'.session('admin.id').')';
            if ($price == 0) {
                $this->error('您输入的金额有误');
            }
            // 资金调整
            $result = $this->model->moneyAdjust($id, $kind, $price, session('admin.id'), $adminName);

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
     * @NodeAnotation(title="编辑")
     */
    public function edit($id)
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');
        
        if ($this->request->isPost()) {
            $post = $this->request->post();
            $rule = [];
            $this->validate($post, $rule);
            Db::startTrans();
            try {
                Db::name('user_money_log')->where('user_id',$id)->save(['agent_id'=>$post['agent_id']]);
                Db::name('order_topup')->where('user_id',$id)->save(['agent_id'=>$post['agent_id']]);
                Db::name('order_cash')->where('user_id',$id)->save(['agent_id'=>$post['agent_id']]);
                $save = $row->save($post);
                Db::commit();
            } catch (\Exception $e) {
                $this->error('保存失败：'.$e->getMessage());
                 Db::rollback();
            }
            $save ? $this->success('保存成功') : $this->error('保存失败');
        }
        $this->assign('row', $row);
        return $this->fetch();
    }
    
    /**
     * @NodeAnotation(title="添加")
     */
    public function add()
    {
        
        if ($this->request->isPost()) {
            $post = $this->request->post();
            $auth = new Auth;
            $username = $post['username'];
            $password = $post['password'];
            $pay_password = $post['pay_password_'];
            $mobile = $post['mobile'];
            $area_code = '';
            //$pay_password = $this->request->param('pay_password/s', '', 'trim,strip_tags,htmlspecialchars');
            
            $ret = $auth->register($username, $password, null, $mobile, $area_code, ['pay_password'=>$pay_password]);
            if($ret){
                $this->success('添加成功');
            }else{
                $this->error('添加失败');
            }
        }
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
                ->withJoin(['user' => ['id', 'nickname', 'username','mobile']], 'LEFT')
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