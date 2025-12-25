<?php

namespace app\admin\model\order;

use app\common\model\TimeModel;

class OrderEarn extends TimeModel
{

    protected $name = "order_earn";

    protected $deleteTime = "delete_time";

    public function getStatusList()
    {
        return [0=>'未结算',2=>'已结算'];
    }

    public function getStatusTextAttr($value, $data)
    {
        $statusList = $this->getStatusList();
        return $statusList[$data['status']] ?? '未知';
    }

    public function agent()
    {
        return $this->belongsTo(\app\admin\model\agent\AgentSystemAdmin::class, 'agent_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_id', 'id');
    }

    public function puser()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_pid', 'id');
    }

    public function ppuser()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_ppid', 'id');
    }

    public function pppuser()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_pppid', 'id');
    }

}