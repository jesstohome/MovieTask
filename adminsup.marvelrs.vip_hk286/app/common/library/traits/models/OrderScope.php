<?php

namespace app\common\library\traits\models;

use app\common\model\OrderService;

trait OrderScope
{
    // 已失效
    public function scopeInvalid($query, $is_with = true)
    {
        return $query->where('status', OrderService::STATUS_INVALID);
    }

    // 已取消/退款
    public function scopeCancel($query, $is_with = true)
    {
        return $query->where(function ($query) {
            $query->where('refund_status', 'not in', [OrderService::AGENT_REFUND_REFUSE, OrderService::REFUND_STATUS_NONE]); //where('status', 'in', [OrderService::STATUS_INVALID, OrderService::STATUS_CANCEL])->
        });
    }

    // 未支付
    public function scopeNopay($query, $is_with = true)
    {
        return $query->where('status', OrderService::STATUS_NOPAY);
    }

    // 已支付,未服务
    public function scopePayed($query, $is_with = true)
    {
        return $query->where('status', OrderService::STATUS_PAYED);
    }

    // 服务中
    public function scopeServing($query, $is_with = true)
    {
        return $query->where('status', 'in', [OrderService::STATUS_TAKED,OrderService::STATUS_ASSIGNED,OrderService::STATUS_SERVING]);
    }

    // 直接付款/购买会员
    public function scopeOther($query, $is_with = true)
    {
        return $query->where('status', OrderService::STATUS_PAYED)->where('order_kind', 'in', ['facepay', 'vip']);
    }

    // 已分配
    public function scopeAssigned($query, $is_with = true)
    {
        return $query->where('status', OrderService::STATUS_ASSIGNED);
    }

    // 已服务,待确认
    public function scopeServiced($query, $is_with = true)
    {
        return $query->where('status', OrderService::STATUS_SERVICED);
    }

    // 已评价
    public function scopeCommented($query, $is_with = true)
    {
        return $query->where('status', OrderService::STATUS_COMMENTED);
    }

    // 已完成
    public function scopeFinish($query, $is_with = true)
    {
        return $query->where('status', Order::STATUS_FINISH);
    }

    public function scopeNorefund($query, $is_with = true)
    {
        return $query->where('refund_status', 'in', [OrderService::AGENT_REFUND_REFUSE, OrderService::REFUND_STATUS_NONE]);
    }
}
