<?php

namespace app\backend\model\order;

use app\common\model\TimeModel;

class OrderProduct extends TimeModel
{

    protected $name = "order_product";

    protected $deleteTime = "delete_time";

    
    
    public function getPaytypeList()
    {
        return ['amount'=>'余额','score'=>'积分','alipay'=>'支付宝','wechat'=>'微信','bank'=>'银行卡','other'=>'其他'];
    }

    public function getSettleTypeList()
    {
        return [1=>'每日派息，到期返本', 2=>'每周派息，到期返本',3=>'每月派息，到期返本',4=>'到期返本返息'];
    }

    public function getStatusList()
    {
        return [0=>'未支付', 1=>'已支付,运行中', 2=>'已完成'];
    }

    public function getPaytypeTextAttr($value, $data)
    {
        $paytypeList = $this->getPaytypeList();
        return $paytypeList[$data['status']] ?? '未知';
    }

    public function getSettleTypeTextAttr($value, $data)
    {
        $settleTypeList = $this->getSettleTypeList();
        return $settleTypeList[$data['settle_type']] ?? '未知';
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