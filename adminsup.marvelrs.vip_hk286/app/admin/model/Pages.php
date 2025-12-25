<?php

namespace app\admin\model;

use app\common\model\TimeModel;

class Pages extends TimeModel
{

    protected $name = "pages";

    protected $deleteTime = "delete_time";

    /**
     * 文章类型
     * @return void
     */
    public function getKindList()
    {
        return [1=>'公司简介',2=>'关于我们',3=>'福利奖励',4=>'佣金规则',5=>'代理合作',6=>'问答',7=>'首页滚动'];
    }
    

    public function getStatusList()
    {
        return ['normal'=>'正常', 'hidden'=>'隐藏'];
    }

}