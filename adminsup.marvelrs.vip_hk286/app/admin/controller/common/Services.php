<?php

namespace app\admin\controller\common;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="客服列表")
 */
class Services extends AdminController
{

    use \app\admin\traits\Curd;

    protected $allowModifyFields = ['status', 'online', 'sort'];

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\common\Services();
        
    }

    
}