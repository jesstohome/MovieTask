<?php

namespace app\backend\model\user;

use app\common\model\TimeModel;

class UserMoneyLog extends TimeModel
{

    protected $name = "user_money_log";

    protected $deleteTime = "delete_time";

    public function getKindList()
    {
        return ['topup'=>'充值','wk'=>'挖矿收入','recom'=>'推广收入','game'=>'游戏收入','sign'=>'签到','valid'=>'可提现','cash'=>'提现'];
    }


    public function user()
    {
        return $this->belongsTo(\app\backend\model\user\User::class, 'user_id', 'id');
    }

}