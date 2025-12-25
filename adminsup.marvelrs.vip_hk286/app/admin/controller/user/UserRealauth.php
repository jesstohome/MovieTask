<?php

namespace app\admin\controller\user;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="实名认证")
 */
class UserRealauth extends AdminController
{

    use \app\admin\traits\Curd;

    protected $relationSearch = true;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\user\UserRealauth();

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
                ->withJoin(['user'=>['id', 'nickname', 'username']], 'LEFT')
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
            $adminName = (session('admin.name') ? session('admin.name') : session('admin.username')).'(ID:'.session('admin.id').')';

            try {
                $result = (new \app\common\model\UserRealauth())->realauthAudit($id, $state, $reason, $adminName);
            } catch (\Exception $e) {
                $this->error('提交失败');
            }
            $result ? $this->success('提交成功') : $this->error('提交失败');
        }
        $this->assign('row', $row);
        return $this->fetch();
    }
}