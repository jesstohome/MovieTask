<?php

namespace app\agent\controller\user;

use app\common\controller\AdminController;
use app\common\controller\AgentController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="邀请码管理")
 */
class Recomno extends AgentController
{

    use \app\admin\traits\Curd;

    protected $relationSearch = true;
    protected $agentSearch = true;
    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\user\User();
        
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
                ->select();
            $data = [
                'code'  => 0,
                'msg'   => '',
                'count' => $count,
                'data'  => $list,
            ];
            return json($data);
        }
        $this->assignconfig('user_pid', $this->request->param('user_pid/d'));
        return $this->fetch();
    }

    /**
     * @NodeAnotation(title="分享")
     */
    public function share($id)
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');

        $row->linkurl = 'https://www.marvelrs.com/#/pages/login/register?invite_code='.$row->recomno;
        $row->qrcode = request()->domain().'/qrcode/build?padding=5&text='.urlencode($row->linkurl);
        $this->assign('row', $row);
        return $this->fetch();
    }
}