<?php

namespace app\backend\model\user;

use app\common\model\TimeModel;
use think\facade\Validate;

class User extends TimeModel
{

    protected $name = "user";

    protected $deleteTime = false;

    protected $append = [
        'join_time',
        'login_time',
    ];

    public function getJoinTimeAttr($value, $data)
    {
        return isset($data['jointime']) && $data['jointime'] ? date('Y-m-d H:i:s', $data['jointime']) : '';
    }

    public function getLoginTimeAttr($value, $data)
    {
        return isset($data['logintime']) && $data['logintime'] ? date('Y-m-d H:i:s', $data['logintime']) : '';
    }

    public function getMobileAttr($value)
    {
        return $value ? substr_replace($value, '****', 3, 4) : $value;
    }

    public function getNicknameAttr($value)
    {
        return Validate::regex($value, "^1\d{10}$") ? substr_replace($value, '****', 3, 4) : $value;
    }

    public function getAvatarAttr($value, $data)
    {
        return $value ?: sysconfig('site', 'user_avatar');
    }


    public function puser()
    {
        return $this->belongsTo(self::class, 'user_pid', 'id');
    }
}