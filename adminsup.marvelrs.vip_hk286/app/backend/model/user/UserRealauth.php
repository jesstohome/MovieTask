<?php

namespace app\backend\model\user;

use app\common\model\TimeModel;

class UserRealauth extends TimeModel
{

    protected $name = "user_realauth";

    protected $deleteTime = "delete_time";

    public function getStatusList()
    {
        return ['audit'=>'待审核','pass'=>'通过','reject'=>'驳回'];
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

}