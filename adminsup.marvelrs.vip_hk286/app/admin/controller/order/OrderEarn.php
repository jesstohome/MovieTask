<?php

namespace app\admin\controller\order;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="订单收益")
 */
class OrderEarn extends AdminController
{

    use \app\admin\traits\Curd;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\order\OrderEarn();
        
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
                ->withJoin(['agent', 'user', 'puser', 'ppuser', 'pppuser'], 'LEFT')
                ->where($where)
                ->count();
            $list = $this->model
                ->withJoin([
                    'agent'=>['id', 'name', 'username'],
                    'user'=>['id', 'nickname', 'username'],
                    'puser'=>['id', 'nickname', 'username'],
                    'ppuser'=>['id', 'nickname', 'username'],
                    'pppuser'=>['id', 'nickname', 'username'],
                ], 'LEFT')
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