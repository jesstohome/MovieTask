<?php

namespace app\backend\model\order;

use app\common\model\TimeModel;

class Order extends TimeModel
{
    protected $name = "order";

    protected $deleteTime = "delete_time";
    
    public function getPaytypeList()
    {
        return ['amount'=>'余额','score'=>'积分','alipay'=>'支付宝','wechat'=>'微信','bank'=>'银行卡','other'=>'其他',];
    }

    public function getStatusList()
    {
        return ['nopay'=>'未支付','payed'=>'已支付','cancel'=>'已取消',];
    }

    public function user()
    {
        return $this->belongsTo(\app\backend\model\user\User::class, 'user_id', 'id');
    }
}