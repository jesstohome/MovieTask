<?php

namespace app\backend\model\order;

use app\common\model\TimeModel;

class OrderTopup extends TimeModel
{

    protected $name = "order_topup";

    protected $deleteTime = "delete_time";

    
    public function getPaytypeList()
    {
        return ['alipay'=>'支付宝','wechat'=>'微信','paypal'=>'PayPal'];
    }

    public function getStatusList()
    {
        return ['nopay'=>'未支付','payed'=>'已支付','cancel'=>'已取消'];
    }

    public function getPaytypeTextAttr($value, $data)
    {
        $paytypeList = $this->getPaytypeList();
        return $paytypeList[$data['paytype']] ?? '未知';
    }

    public function getStatusTextAttr($value, $data)
    {
        $statusList = $this->getStatusList();
        return $statusList[$data['status']] ?? '未知';
    }


    public function user()
    {
        return $this->belongsTo(\app\backend\model\user\User::class, 'user_id', 'id');
    }

    public function puser()
    {
        return $this->belongsTo(\app\backend\model\user\User::class, 'user_pid', 'id');
    }
}