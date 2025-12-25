<?php

namespace app\admin\model\user;

use app\common\model\TimeModel;

class UserBankcard extends TimeModel
{

    protected $name = "user_bankcard";

    protected $deleteTime = "delete_time";

    public function getKindList()
    {
        return ['bank'=>'銀行卡','erc'=>'ERC-20','trc'=>'TRC-20'];
    }

    public function getKindTextAttr($value, $data)
    {
        $kindList = $this->getKindList();
        return $kindList[$data['kind']] ?? '未知';
    }


    public function user()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_id', 'id');
    }

}