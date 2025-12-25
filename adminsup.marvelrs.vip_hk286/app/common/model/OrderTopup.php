<?php

namespace app\common\model;

use app\exception\Exception;
use fast\Random;
use think\facade\Db;

/**
 * 充值订单
 */
class OrderTopup extends TimeModel
{
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    public function getPaytypeTextAttr($value, $data)
    {
        $paytypeList = ['glpay'=>__('GlPay'), 'entpay'=>'EntPay'];
        return $paytypeList[$data['paytype']] ?? __('Is not set');
    }


    /**
     * 充值列表
     * @param $user_id
     * @return void
     */
    public function list_data($user_id,$page)
    {
        $list = $this->where('user_id', $user_id)->field('id,user_pid,user_id,order_sn,order_price,pay_price,order_id,paytype,trade_no,status,pay_time,create_time')->order('id desc')->paginate(['list_rows' => 10,'page' => $page])->each(function($item, $key){
                $item->order_price = number_format($item->order_price);
            });
        if (!$list->isEmpty()){
            $list->append(['paytype_text']);
        }
        return $list;
    }

    /**
     * 充值订单
     * @param $params
     * @return void
     */
    public function addOrder($params=[])
    {
        $auth = \app\common\library\Auth::instance();

        $reward_money = 0;
//        $topup_amount2 = intval(sysconfig('amount', 'topup_amount2'));
//        $topup_award2 = floatval(sysconfig('amount', 'topup_award2'));
//        $topup_amount1 = intval(sysconfig('amount', 'topup_amount1'));
//        $topup_award1 = floatval(sysconfig('amount', 'topup_award1'));
//        if ($topup_amount2 > 0 && $topup_award2 > 0 && $params['price'] >= $topup_amount2) {
//            $reward_money = $params['price'] * $topup_award2 / 100;
//        } elseif ($topup_amount1 > 0 && $topup_award1 > 0 && $params['price'] >= $topup_amount1) {
//            $reward_money = $params['price'] * $topup_award1 / 100;
//        }

        $order_sn = 'TU'.date('ymdHis').Random::numeric();
        $insert = [
            'user_id' => $auth->id,
            'user_pid' => $auth->user_pid,
            'agent_id' => $auth->agent_id,
            'image'=>$params['image'] ?? null,
            'order_sn' => $order_sn,
            'order_price' => $params['price'],
            'pay_price' => $params['price'],
            'reward_money' => $reward_money,
            'paytype' => $params['paytype'],
        ];
        Db::startTrans();
        try {
            $orderTopup = $this->create($insert);
            if ($orderTopup === false) {
                throw new Exception(__('Submit fail'));
            }
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception(__('Submit fail'));
        }

        return ['order_id'=>$orderTopup->id, 'price'=>$orderTopup->order_price];
    }

    /**
     * 成功支付回调
     * @param $order_id
     * @param $trade_no
     * @param $pay_price
     * @param $paytype
     */
    public function paySuccess($order_id, $trade_no, $pay_price, $paytype=null, $data=[])
    {
        if (is_null($paytype)) {
            $orderTopup = $this->where('id', $order_id)->order('id desc')->find();
        } else {
            $orderTopup = $this->where('order_id', $order_id)->order('id desc')->find();
        }

        if (empty($orderTopup) || $orderTopup->status != 'nopay') {
            return true;
        }
        if ($paytype) {
            $orderTopup->paytype = $paytype;
        }
        $orderTopup->pay_price = $pay_price;
        $orderTopup->trade_no = $trade_no;
        $orderTopup->status = 'payed';
        $orderTopup->pay_time = time();
        $orderTopup->ext = is_array($data) ? json_encode($data) : $data;

        Db::startTrans();
        try {
            $orderTopup->save();

            User::money(bcadd($orderTopup->order_price, $orderTopup->reward_money, 2), $orderTopup->user_id, 'Topup money', 'topup', ['order_id'=>$orderTopup->id]);

            // 邀请变为有效邀请 改为 完成一个订单
//            \app\api\model\UserRecomLog::validUser($orderTopup->user_id);

            // 充值统计
            TopupStat::save_data($orderTopup->user_id, $orderTopup->agent_id);

            // 检查是否达到升级标准
            \app\common\model\User::updateLevel($orderTopup->user_id);

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception($e->getMessage() ?: __('Submit fail'));
        }
        return true;
    }
}
