<?php

namespace app\common\model;

use app\exception\Exception;
use fast\Random;
use think\facade\Db;

/**
 * 产品订单
 */
class OrderProduct extends TimeModel
{
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    public function getPayTimeAttr($value)
    {
        return $value ? date('Y-m-d H:i:s', $value) : $value;
    }

    public function getStatusList()
    {
        return [0=>__('Order product nopay'), 1=>__('Order product running'), 2=>__('Order product finish')];
    }

    public function getStatusTextAttr($value, $data)
    {
        $statusList = $this->getStatusList();

        return $statusList[$data['status']] ?? __('Is not set');
    }

    /**
     * 产品订单
     * @param $params
     * @return void
     */
    public function addOrder($params=[])
    {
        $auth = \app\common\library\Auth::instance();
        $params['nums'] = $params['nums'] ?? 1;
        $product = \app\api\model\Product::find($params['product_id']);
        if (empty($product) || $product->status != 1) {
            throw new Exception(__('Product none'));
        }
        // 判断是否在销售时间内
        $today = date('Y-m-d');
        if ($product->start_date && $product->start_date != '0000-00-00' && $product->end_date && $product->end_date != '0000-00-00' && $today < $product->start_date || $today > $product->end_date) {
            throw new Exception(__('The product was not available to buy'));
        }

        // 判断是否限购
        if ($product->limit > 0) {
            $buyCount = $this->where('user_id', $auth->id)->where('product_id', $product->id)->where('status', '>=', 1)->order('id desc')->sum('nums');
            if ($buyCount + $params['nums'] > $product->limit) {
                throw new Exception(str_replace(['{limit_nums}', '{buy_nums}'], [$product->limit, $buyCount], __('Product limit nums')));
            }
        }

        $day_earn = $product->day_earn;
        if ($product->activity_id) {
            if ($auth->level <= 0) {
                throw new Exception(__('You not VIP'));
            }
            $activity = \app\api\model\ProductActivity::find($product->activity_id);
            if (empty($activity) || $activity->status != 1) {
                throw new Exception(__('Product activity none'));
            } elseif (date('w') != $activity->sale_week) { // 购买时间，每周（$activity->sale_week）
                throw new Exception(__('Product not start'));
            }
            $day_earn = $activity['vip'.$auth->level.'_day_earn'];
            if ($activity->limit_nums > 0) {
                $buyNums = $this->where('user_id', $auth->id)->where('product_id', $product->id)->where('activity_id', $activity->id)->where('status', '>=', 1)->whereWeek('pay_time')->order('id desc')->sum('nums');
                if ($buyNums + $params['nums'] > $activity->limit_nums) {
                    throw new Exception(str_replace(['{limit_nums}', '{buy_nums}'], [$activity->limit_nums, $buyNums], __('Product limit nums')));
                }
            }
        }
        $orderPrice = bcmul($product->price, $params['nums'], 2);
        if ($orderPrice > $auth->money) {
            throw new Exception(__('Money done to topup'));
        }

        // 总的每日收益
        $totalDayEarn = $day_earn * $product->days;
        // 总的月分红
        $totalMonthEarn = $product->month_earn > 0 && $product->days >= 30 ? (floor($product->days / 30) * $product->month_earn) : 0;
        // 总收益
        $total_earn = bcadd($totalDayEarn, $totalMonthEarn, 2);
        $order_sn = 'PD'.date('ymdHis').Random::numeric();
        $insert = [
            'user_id' => $auth->id,
            'agent_id' => $auth->agent_id,
            'user_pid' => $auth->user_pid,
            'order_sn' => $order_sn,
            'order_price' => $orderPrice,
            'paytype' => $params['paytype'] ?? null,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'product_image' => $product->image,
            'product_price' => $product->price,
            'product_description' => $product->description,
            'nums' => $params['nums'],
            'activity_id' => $activity->id ?? 0,
            // 'start_date' => date('Y-m-d', strtotime('+1 day')),
            // 'end_date' => date('Y-m-d', strtotime('+'.$product->days.' day')),
            'start_date' => date('Y-m-d'),
            'end_date' => $product->days > 1 ? date('Y-m-d', strtotime('+'.($product->days - 1).' day')) : date('Y-m-d'),
            'total_days' => $product->days,
            'settle_type' => $product->settle_type,
            'day_earn' => bcmul($day_earn, $params['nums'], 2),
            'month_earn' => bcmul($product->month_earn, $params['nums'], 2),
            'total_earn' => bcmul($total_earn, $params['nums'], 2),
        ];
        Db::startTrans();
        try {
            $orderProduct = $this->create($insert);
            if ($orderProduct === false) {
                throw new Exception(__('Submit fail'));
            }
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception(__('Submit fail'));
        }

        return ['order_id'=>$orderProduct->id, 'price'=>$orderProduct->order_price];
    }

    /**
     * 成功支付回调 -- 弃用
     * @param $order_id
     * @param $trade_no
     * @param $pay_price
     * @param $paytype
     */
    public function paySuccess($order_id, $trade_no, $pay_price, $paytype=null)
    {
        $orderProduct = $this->where('order_id', $order_id)->order('id desc')->find();
        if (empty($orderProduct) || $orderProduct->status != 0) {
            return true;
        }
        if ($paytype) {
            $orderProduct->paytype = $paytype;
        }

        $orderProduct->pay_price = $pay_price;
        $orderProduct->trade_no = $trade_no;
        $orderProduct->status = 1;
        $orderProduct->pay_time = time();
        $orderProduct->save();

        // 订单支付后的事件
        event('OrderPayAfter', $orderProduct);

        return true;
    }

    /**
     * 订单列表
     */
    public function list_data($user_id, $status=0, $date='')
    {
        $order = $this->where('user_id', $user_id);
        if ($status != 0) {
            $order = $order->where('status', $status);
        }
        if ($date) {
            $order = $order->whereDay('create_time', $date);
        }
        $list = $order->withoutField('order_id,trade_no,user_pid,update_time,delete_time')->order('id desc')->paginate(100);
//        if ($user_id == 120001) {
//            echo $order->getLastSql();exit();
//        }
        return $list->isEmpty() ? $list : $list->append(['status_text']);
    }

    /**
     * 订单详情
     */
    public function detail($user_id, $order_id)
    {
        $orderProduct = $this->where('id', $order_id)->withoutField('order_id,trade_no,user_pid,update_time,delete_time')->find();
        if (empty($orderProduct) || $orderProduct->user_id != $user_id) {
            throw new Exception(__('Order none'));
        }

        return $orderProduct->append(['status_text']);
    }

    public function product()
    {
        return $this->belongsTo(\app\api\model\Product::class, 'product_id', 'id')->field(['title','description','image']);
    }

}
