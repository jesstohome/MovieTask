<?php

// +----------------------------------------------------------------------
// | EasyAdmin
// +----------------------------------------------------------------------
// | PHP交流群: 763822524
// +----------------------------------------------------------------------
// | 开源协议  https://mit-license.org 
// +----------------------------------------------------------------------
// | github开源项目：https://github.com/zhongshaofa/EasyAdmin
// +----------------------------------------------------------------------

namespace app\agent\model;


use app\common\model\TimeModel;

class SystemAdmin extends TimeModel
{
    protected $name = 'agent_system_admin';

    protected $deleteTime = 'delete_time';

    public function getPhoneTextAttr($value, $data)
    {
        return $data['phone'] ? substr_replace($data['phone'], '***', 3, 4) : $data['phone'];
    }

    public function getAuthList()
    {
        $list = (new SystemAuth())
            ->where('status', 1)
            ->column('title', 'id');
        return $list;
    }

}