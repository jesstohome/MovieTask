<?php

namespace app\admin\model\user;

use app\common\model\TimeModel;

class UserSign extends TimeModel
{

    protected $name = "user_sign";

    protected $deleteTime = "delete_time";



    public function user()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_id', 'id');
    }

}