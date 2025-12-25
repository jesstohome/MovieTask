<?php

namespace app\backend\model\order;

use app\common\model\TimeModel;

class OrderCash extends TimeModel
{

    protected $name = "order_cash";

    protected $deleteTime = "delete_time";

    
    
    public function getPaytypeList()
    {
        return ['alipay'=>'支付宝','wechat'=>'微信','bankcard'=>'银行卡','other'=>'其他',];
    }

    public function getStatusList()
    {
        return ['audit'=>'待审核','pass'=>'审核通过','reject'=>'驳回',];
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