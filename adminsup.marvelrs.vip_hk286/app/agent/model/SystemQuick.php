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

class SystemQuick extends TimeModel
{
    protected $name = 'agent_system_quick';
    protected $deleteTime = 'delete_time';

}