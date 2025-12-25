<?php

namespace app\admin\controller;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="短信验证码")
 */
class Sms extends AdminController
{

    use \app\admin\traits\Curd;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\Sms();

        $eventList = $this->model->getEventList();
        $this->assign('eventList', $eventList);
        $this->assignconfig('eventList', $eventList);
    }

    
}