<?php

namespace app\agent\model\order;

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
        return ['audit'=>'待审核','pass'=>'审核通过','reject'=>'驳回','traning'=>'转账中', 'traned'=>'转账成功'];
    }

    public function getTransStatusTextAttr($value, $data)
    {
        $statusList = ['ing'=>'转账中', 'success'=>'转账成功', 'fail'=>'转账失败'];
        return $statusList[$data['trans_status']] ?? '待审核';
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

    public function getAgentStatusTextAttr($value, $data)
    {
        $statusList = $this->getStatusList();
        return $statusList[$data['agent_status']] ?? '未知';
    }


    public function user()
    {
        return $this->belongsTo(\app\agent\model\user\User::class, 'user_id', 'id');
    }

    public function puser()
    {
        return $this->belongsTo(\app\agent\model\user\User::class, 'user_pid', 'id');
    }
}