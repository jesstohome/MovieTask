<?php

namespace app\backend\model\user;

use app\common\model\TimeModel;

class OrderEarnLog extends TimeModel
{

    protected $name = "order_earn_log";

    protected $deleteTime = "delete_time";

    public function getStatusList()
    {
        return [0=>'未领取',1=>'已领取',2=>'已过期'];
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