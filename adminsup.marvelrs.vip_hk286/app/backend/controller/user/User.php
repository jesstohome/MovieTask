<?php

namespace app\backend\controller\user;

use app\common\controller\AdminController;
use app\common\model\Agent;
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

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\backend\model\user\User();
        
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
                ->withJoin(['puser'], 'LEFT')
                ->where($where)
                ->count();
            $list = $this->model
                ->withJoin(['puser'=>['id', 'nickname', 'username']], 'LEFT')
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
     * @NodeAnotation(title="详情资料")
     */
    public function detail($id='')
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');
        $this->assign('row', $row);
        return $this->fetch();
    }


    /**
     * @NodeAnotation(title="用户列表")
     */
    public function selectpage($keyword)
    {
        $city = $this->model->where('code', $code)->where('level', $level)->find();
        $list = Db::name('city')->where('pid', $city['id'])->field("id,name,code as value")->order('code asc')->select()->toArray();

        return json($list);
    }
}