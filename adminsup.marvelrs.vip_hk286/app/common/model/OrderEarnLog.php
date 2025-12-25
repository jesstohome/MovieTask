<?php

namespace app\common\model;

use app\exception\Exception;
use think\facade\Db;

/**
 * 挖矿收益
 */
class OrderEarnLog extends TimeModel
{
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    public function getStatusList()
    {
        return [0=>__('Earn log kind0'),1=>__('Earn log kind1'),2=>__('Earn log kind2')];
    }

    public function getMemoAttr($value)
    {
        return $value ? __($value) : $value;
    }

    public function getStatusTextAttr($value, $data)
    {
        $statusList = $this->getStatusList();

        return $statusList[$data['status']] ?? __('Is not set');
    }

    /**
     * 收益记录
     * @param $user_id
     * @param $product_id
     * @return void
     */
    public function list_data($user_id, $order_id=null)
    {
        $earnLog = $this->where('user_id', $user_id);
        if ($order_id) {
            $earnLog = $earnLog->where('order_id', $order_id);
        }
        $list = $earnLog->field('id,user_id,order_id,adddate,money,status,memo,create_time')->order('id desc')->select();

        return $list->isEmpty() ? $list : $list->append(['status_text']);
    }

    /**
     * 发放收益
     * @param $order  订单信息
     * @return void
     */
    public function sendEarn($orderProduct)
    {
        if (is_numeric($orderProduct)) {
            $orderProduct = OrderProduct::find($orderProduct);
        }

        $todayDate = date('Y-m-d');
        if (empty($orderProduct) || $orderProduct->status != 1 || $orderProduct->start_date > $todayDate) return;

        // 若周期已达最大天数，则订单更新为已完成状态
        if ($orderProduct->run_days >= $orderProduct->total_days || $orderProduct->end_date <= $todayDate) {
            $orderProduct->status = 2;
            return $orderProduct->save() ? true : false;
        }

        // 查询当天是否已发放收益
        $todayCount = $this->where('user_id', $orderProduct->user_id)->where('order_id', $orderProduct->id)->where('adddate', $todayDate)->order('id desc')->count();
        if ($todayCount) return true;

        $orderProduct->run_days += 1;
        // 若运行天数等于周期，或结束时间为今天，则更新状态为完成
        if ($orderProduct->run_days == $orderProduct->total_days || $orderProduct->end_date == $todayDate) {
            $orderProduct->status = 2;
        }

        // 每满30天，发放月份红
        $monthEarn = 0;
//        if ($orderProduct->run_days % 30 == 0) {
//            $monthEarn = $orderProduct->month_earn;
//        }

        $insert = [
            'user_id' => $orderProduct->user_id,
            'user_pid' => $orderProduct->user_pid,
            'agent_id' => $orderProduct->agent_id,
            'order_id' => $orderProduct->id,
            'order_sn' => $orderProduct->order_sn,
            'adddate' => $todayDate,
            'day_earn' => $orderProduct->day_earn,
            'month_earn' => $monthEarn,
            'money' => bcadd($orderProduct->day_earn, $monthEarn, 2),
            'memo' => 'Send day earn'
        ];

        Db::startTrans();
        try {
            $earnLog = $this->create($insert);
            if ($earnLog === false) return;

            $orderProduct->save();

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
        }
    }

    /**
     * 领取收益
     * @param $order_id 订单ID
     * @return void
     */
    public function takeEarn($order_id)
    {
        $auth = \app\common\library\Auth::instance();

        $orderProduct = OrderProduct::where('user_id', $auth->id);
        if ($order_id) {
            $orderProduct = $orderProduct->where('id', $order_id);
        }
        $orderProductList = $orderProduct->where('status', 'in', [1, 2])->where('settle_status', '<>', 2)->order('id asc')->select();
        if ($orderProductList->isEmpty()) {
            throw new Exception($order_id ? __('Order none') : __('None earn to taked'));
        }

        $isTake = false;
        // 领取收益
        foreach ($orderProductList as $order) {
            Db::startTrans();
            try {
                // 领取日收益
                $order = $this->takeDayEarn($auth, $order);
                // 结算收益
                $isTake = $this->settleEarn($auth, $order);

                Db::commit();
            } catch (Exception $e) {
                Db::rollback();
            }
        }

        if ($isTake === false) {
            throw new Exception(__('Earn take fail'));
        }

        return true;
    }

    // 领取日收益
    public function takeDayEarn($auth, $order)
    {
        $earnLog = $this->where('user_id', $order->user_id)->where('order_id', $order->id)->where('adddate', date('Y-m-d'))->order('id desc')->find();
        if (!empty($earnLog) && $earnLog->status == 0) {
            $order->taked_earn = bcadd($order->taked_earn, $earnLog->day_earn, 2);
            $order->unsettle_earn = bcadd($order->unsettle_earn, $earnLog->day_earn, 2);
            $order->settle_status = 1;
            $order->save();

            $earnLog->status = 1;
            $earnLog->save();

            // 领取每日收益
            User::money($earnLog->day_earn, $order->user_id, 'Take day earn', 'wk', ['order_id'=>$order->id, 'earn_log_id'=>$earnLog->id]);
        }

        return $order;
    }

    /**
     * (部分)收益结算
     * settle_type 结算方式:1=每日派息，到期返本, 2=每周派息，到期返本,3=每月派息，到期返本,4=到期返本返息
     * @param $auth
     * @param $order
     */
    public function settleEarn($auth, $order)
    {
        $isSettle = false; // 是否结算
        if ($order->settle_type == 1) {
            $isSettle = true;
        } elseif ($order->settle_type == 2 && ($order->run_days % 7 == 0)) {
            $isSettle = true;
        } elseif ($order->settle_type == 3 && ($order->run_days % 30 == 0)) {
            $isSettle = true;
        } elseif ($order->run_days == $order->total_days) {
            $isSettle = true;
        }
        if ($isSettle !== true || $order->unsettle_earn <= 0 || $order->settle_status != 1) return false;

        $monthEarn = 0;
        if ($order->status == 2) {
            if ($order->total_days >= 30) {
                $monthEarn = floor($order->total_days / 30) * $order->month_earn;
                if ($monthEarn > 0) {
                    // 发放月分红
                    User::money($monthEarn, $order->user_id, 'Send month earn', 'wk', ['order_id'=>$order->id]);
                }
            }

            // 返还本金 Devolução do principal
            if ($order->order_price > 0) {
                $monthEarn = bcadd($monthEarn, $order->order_price, 2);
                User::money($order->order_price, $order->user_id, 'Return the principal', 'wk', ['order_id'=>$order->id]);
            }
        }

        // 添加可提现金额
        User::money(bcadd($order->unsettle_earn, $monthEarn, 2), $order->user_id, 'Send withdraw money', 'valid', ['order_id'=>$order->id]);

        $order->total_settle_earn = bcadd($order->total_settle_earn, $order->unsettle_earn, 2);
        $order->unsettle_earn = 0;
        $order->settle_status = $order->status == 2 ? 2 : 0;
        return $order->save() ? true : false;
    }
}
