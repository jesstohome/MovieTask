<?php

namespace app\admin\model;

use app\common\model\TimeModel;

class Sms extends TimeModel
{

    protected $name = "sms";

    protected $createTime = 'createtime';
    protected $deleteTime = false;


    public function getEventList()
    {
        return [
            'register'=>'注册',
            'mobilelogin'=>'手机号登录',
            'changemobile'=>'手机号变更',
            'changepwd'=>'修改密码',
            'resetpwd'=>'重置密码'
        ];
    }

}