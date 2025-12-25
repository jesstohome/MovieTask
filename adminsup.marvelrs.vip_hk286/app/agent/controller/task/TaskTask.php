<?php

namespace app\agent\controller\task;

use app\common\controller\AdminController;
use app\common\controller\AgentController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="策略定制")
 */
class TaskTask extends AgentController
{

    use \app\admin\traits\Curd;
//    protected $agentSearch = true;
    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\task\TaskTask();
        
        $this->assign('getModeList', $this->model->getModeList());

        $this->assign('getStatusList', $this->model->getStatusList());

    }

    /**
     * @NodeAnotation(title="列表")
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            if (input('selectFields')) {
                if (!empty($this->request->post('keyword'))){
                    $this->selectWhere[] = ['name','like','%'.$this->request->post('keyword').'%'];
                }
                return $this->selectList();
            }
            list($page, $limit, $where) = $this->buildTableParames();
            $count = $this->model
                ->where($where)
                ->count();
            $list = $this->model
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