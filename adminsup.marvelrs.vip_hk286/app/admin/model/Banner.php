<?php

namespace app\admin\model;

use app\common\model\TimeModel;

class Banner extends TimeModel
{

    protected $name = "banner";

    protected $deleteTime = "delete_time";


    public function getKindList()
    {
        return ['index_top'=>'首页顶部'];
    }

    public function getStatusList()
    {
        return ['normal'=>'正常', 'hidden'=>'隐藏'];
    }

}