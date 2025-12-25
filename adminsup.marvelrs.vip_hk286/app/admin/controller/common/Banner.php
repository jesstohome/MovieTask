<?php

namespace app\admin\controller\common;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="轮播图")
 */
class Banner extends AdminController
{

    use \app\admin\traits\Curd;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\Banner();

        $statusList = $this->model->getStatusList();
        $this->assign('statusList', $statusList);
        $this->assignconfig('statusList', $statusList);

        $kindList = $this->model->getKindList();
        $this->assign('kindList', $kindList);
        $this->assignconfig('kindList', $kindList);
        
        $this->assignconfig('languageList', config('lang.language_list'));
    }


}