<?php

namespace app\agent\model\user;

use app\common\model\TimeModel;

class UserBankcard extends TimeModel
{

    protected $name = "user_bankcard";

    protected $deleteTime = "delete_time";



    public function user()
    {
        return $this->belongsTo(\app\agent\model\user\User::class, 'user_id', 'id');
    }

}