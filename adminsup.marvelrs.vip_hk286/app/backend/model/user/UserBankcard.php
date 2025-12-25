<?php

namespace app\backend\model\user;

use app\common\model\TimeModel;

class UserBankcard extends TimeModel
{

    protected $name = "user_bankcard";

    protected $deleteTime = "delete_time";



    public function user()
    {
        return $this->belongsTo(\app\backend\model\user\User::class, 'user_id', 'id');
    }

}