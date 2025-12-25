<?php

namespace app\common\model;

/**
 * 用户资金明细
 */
class UserMoneyLog extends TimeModel
{
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    public function getKindList()
    {
        return [
                    'money'=>__('The balance of'),
                    'topup'=>__('Money log kind topup'),
                    'wk'=>__('Money log kind wk'),
                    'recom'=>__('Money log kind recom'),
                    'game'=>__('Money log kind game'),
                    'sign'=>__('Money log kind sign'),
                    'valid'=>__('Money log kind valid'),
                    'cash'=>__('Money log kind cash'),
                    'cashback'=>__('Money log kind cashback'),
                    'order_earn'=>__('Money log kind order earn'),
                    'register' => __('Registration bonus '),
                    'consume' => __('Order consumption'),
                    'amountback'=>__('Refund amount'),
                ];
    }

    public function getKindTextAttr($value, $data)
    {
        $kindList = $this->getKindList();
        return $kindList[$data['kind']] ?? __('Is not set');
    }

    public function getMemoAttr($value)
    {
        return $value ? __($value) : $value;
    }

    /**
     * 资金明细
     */
    public function list_data($user_id, $kind)
    {
        $limit = 10;
        $userMoneyLog = $this->where('user_id', $user_id);
        if ($kind == 'income') {
            $userMoneyLog = $userMoneyLog->where('kind', 'in', ['wk', 'recom', 'sign']);
            $limit = 20;
        } elseif ($kind) {
            $userMoneyLog = $userMoneyLog->where('kind', $kind);
        }else{
//            $userMoneyLog = $userMoneyLog->where('kind', 'order_earn');
        }
        $list = $userMoneyLog->field('id,user_id,kind,money,memo,order_id,is_system,create_time')->order('id desc')->paginate($limit);
        if ($list->isEmpty() !== true) {
            $list = $list->append(['kind_text']);
        }

        return $list;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id')->bind(['nickname', 'avatar']);
    }
}
