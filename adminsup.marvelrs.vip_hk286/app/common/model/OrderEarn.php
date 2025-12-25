<?php

namespace app\common\model;

use app\exception\Exception;

/**
 * 添加订单收益
 */
class OrderEarn extends TimeModel
{
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    /**
     * 添加收益
     * @param $orderProduct
     * @return void
     */
    public function addEarn($orderProduct)
    {
        $auth = \app\common\library\Auth::instance();
        $level = \app\api\model\UserLevel::find($orderProduct->level);

        $commission_rate1 = sysconfig('amount', 'commission_rate1');
        $commission_rate2 = sysconfig('amount', 'commission_rate2');
        $commission_rate3 = sysconfig('amount', 'commission_rate3');
        if ($commission_rate1 < 0 || $commission_rate1 > 100 || $commission_rate2 < 0 || $commission_rate2 > 100 || $commission_rate3 < 0 || $commission_rate3 > 100) {
            throw new Exception(__('Add order fail'));
        }

        $insert = [
            'user_id' => $auth->id,
            'agent_id' => $auth->agent_id,
            'order_id' => $orderProduct->id,
            'order_sn' => $orderProduct->order_sn,
            'level' => $orderProduct->level,
            'order_price' => $orderProduct->order_price,
            'earn_rate' => $level->earn_rate,
            'order_earn' => $orderProduct->order_price * $level->earn_rate / 100,
            'user_pid' => $auth->user_pid,
            'earn_rate1' => sysconfig('amount', 'commission_rate1'),
            'task_id' => $orderProduct->task_id
        ];
        $insert['order_earn1'] = $orderProduct->order_price * $insert['earn_rate1'] / 100;

        // 上上级 收益
        $puser = User::find($auth->user_pid);
        if ($puser && $puser->user_pid) {
            $insert['user_ppid'] = $puser->user_pid;
            $insert['earn_rate2'] = sysconfig('amount', 'commission_rate2');
            $insert['order_earn2'] = $orderProduct->order_price * $insert['earn_rate2'] / 100;

            // 上上上级收益
            $ppuser = User::find($puser->user_pid);
            if ($ppuser && $ppuser->user_pid) {
                $insert['user_pppid'] = $ppuser->user_pid;
                $insert['earn_rate3'] = sysconfig('amount', 'commission_rate3');
                $insert['order_earn3'] = $orderProduct->order_price * $insert['earn_rate3'] / 100;
            }
        }
        return $this->create($insert);
    }

    /**
     * 发放收益
     * @param $orderProduct
     * @return void
     */
    public function sendEarn($orderProduct)
    {
        $auth = \app\common\library\Auth::instance();
        $level = \app\api\model\UserLevel::find($orderProduct->level);

        $orderEarn = $this->where('user_id', $auth->id)->where('order_id', $orderProduct->id)->order('id desc')->find();
        if (empty($orderEarn) || $orderEarn->status != 0) {
            // 如果收益不存在或者已经发放，则不处理
            return;
        }

        if ($orderEarn->order_earn > 0) {
            // 发放 订单佣金收益
            User::money($orderEarn->order_earn, $orderEarn->user_id, 'Order commission income', 'order_earn', ['order_id'=>$orderProduct->id, 'order_earn_id'=>$orderEarn->id]);
        }
        if ($orderEarn->order_earn1 > 0) {
            // 发放 一级佣金收益
            User::money($orderEarn->order_earn1, $orderEarn->user_pid, 'First-tier commission income', 'commission1', ['order_id'=>$orderProduct->id, 'order_earn_id'=>$orderEarn->id]);
        }
        if ($orderEarn->order_earn2 > 0) {
            // 发放 二级佣金收益
            User::money($orderEarn->order_earn2, $orderEarn->user_ppid, 'Secondary commission income', 'commission2', ['order_id'=>$orderProduct->id, 'order_earn_id'=>$orderEarn->id]);
        }
        if ($orderEarn->order_earn3 > 0) {
            // 发放 三级佣金收益
            User::money($orderEarn->order_earn3, $orderEarn->user_pppid, 'Tertiary commission income', 'commission3', ['order_id'=>$orderProduct->id, 'order_earn_id'=>$orderEarn->id]);
        }
    }


    public function scopeAge($query)
    {
        $query->where('age','>',20)->limit(10);
    }
}
