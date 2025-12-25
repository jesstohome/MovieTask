<?php

namespace app\admin\model\user;

use app\common\model\TimeModel;

class UserMoneyLog extends TimeModel
{

    protected $name = "user_money_log";

    protected $deleteTime = "delete_time";

    public function getKindList()
    {
        return [
            'topup'=>'充值','recom'=>'推广收入','register'=>'注册彩金','valid'=>'可提现','cash'=>'提现','cashback'=>'提现返还',
            'consume'=>'消费(抢单)','amountback'=>'返还本金','order_earn'=>'订单收益','commission1'=>'一级佣金',
            'commission2'=>'二级佣金','commission3'=>'三级佣金','money'=>'资金调整'
        ];
    }

    public function getMemoAttr($value)
    {

        return $value ? lang($value, [], 'zh-cn') : $value;
    }

    public function user()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_id', 'id');
    }

}