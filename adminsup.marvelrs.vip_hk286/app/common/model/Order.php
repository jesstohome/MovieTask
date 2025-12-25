<?php

namespace app\common\model;

use app\common\library\Auth;
use app\exception\Exception;
use function GuzzleHttp\Promise\all;
use Symfony\Component\HttpFoundation\Request;
use Yansongda\Pay\Events;
use Yansongda\Pay\Gateways\Wechat\Support;
use Yansongda\Pay\Pay;
use Yansongda\Pay\Log;
use think\facade\Db;
use fast\Random;

/**
 * 总订单列表
 */
class Order extends TimeModel
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    /**
     * 添加支付订单和拉起支付
     * @param int $order_id 订单号
     * @param string $type     订单类型:topup=充值, product=产品
     * @param string $paytype  支付方式:wechat=微信,alipay=支付宝,paypal=PayPal支付
     * @param string $platform 支付平台:wxOfficialAccount=公众号,wxMiniProgram=小程序
     */
    public function addOrder($order_id, $type, $paytype, $platform=null)
    {
    	if ($type == 'topup') {
    		$orderData = OrderTopup::find($order_id);
            if (empty($orderData) || $orderData->status != 'nopay') {
                throw new Exception(__('Order none or vilied'));
            } elseif ($orderData->status == 'payed') {
                throw new Exception(__('Order payed'));
            }
    	} elseif ($type == 'product') {
            $orderData = OrderProduct::find($order_id);
            if (empty($orderData) || $orderData->status != 0) {
                throw new Exception(__('Order none or vilied'));
            } elseif ($orderData->status == 1) {
                throw new Exception(__('Order payed'));
            }
        }
        $auth = Auth::instance();

    	$pay_order_sn = date('YmdHis').$auth->id.Random::numeric();
    	$insert = [
			'type' => $type,
			'user_id' => $auth->id,
            'agent_id' => $auth->agent_id,
			'order_sn' => $orderData->order_sn,
			'pay_order_sn' => $pay_order_sn,
			'total_price' => $orderData->order_price,
            'paytype' => $paytype,
			'platform' => $platform
    	];

        Db::startTrans();
        try {
            $order = $this->create($insert);
            if ($order === false) {
                throw new Exception(__('Order none or vilied'));
            }
            $orderData->order_id = $order->id;
            $orderData->paytype = $order->paytype;
            $orderData->save();

            if ($type == 'product' && $paytype == 'amount') {
                $payResult = $this->amountPay($order, $orderData);

                $payinfo = [
                    'pay_data' => $payResult,
                    'pay_action' => 'amount',
                ];
            } elseif ($paytype == 'wechat' || $paytype == 'alipay') {
                $payinfo = $this->wechatAlipay($order, $paytype, $platform);
            } elseif ($paytype == 'qepay' || $paytype == 'qepay1') {
                $order->goods_name = $orderData->product_title ?: 'Balance recharge';
                $payinfo = $this->eqPay($order, $platform);
            } elseif ($paytype == 'bxpay') {
                $payinfo = $this->bxPay($order, $platform);
            } elseif ($paytype == 'ninepay') {
                $payinfo = $this->ninePay($order, $platform);
            } elseif ($paytype == 'entpay') {
                $payinfo = $this->entPay($order, $platform);
            } elseif ($paytype == 'glpay') {
                $payinfo = $this->glPay($order, $platform);
            } else {
                throw new Exception(__('Order none or vilied'));
            }

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception(__('Order none or vilied'));
        }

        return $payinfo ?? false;
    }

    // Eq支付
    public function eqPay($order, $platform)
    {
        $pay = new \app\common\service\PayQeService($platform);
        $result = $pay->create($order);

        unset($order->goods_name);
        $order->trade_no = $result['orderNo'];
        $order->save();

        $payinfo = [
            'type' => 'url',
            'pay_data' => [
                'url' => $result['payInfo'],
            ],
            'order_id' => $order->id,
            'order_sn' => $order->pay_order_sn
        ];
        return $payinfo;
    }

    // 巴西支付
    public function bxPay($order, $platform)
    {
        $pay = new \app\common\service\PayBxService($platform);
        $result = $pay->create($order);

//        $order->trade_no = $result['orderNo'];
//        $order->save();

        $payinfo = [
            'type' => 'url',
            'pay_data' => [
                'url' => $result['payUrl'],
            ],
            'order_id' => $order->id,
            'order_sn' => $order->pay_order_sn
        ];
        return $payinfo;
    }

    // ninePay
    public function ninePay($order, $platform)
    {
        $pay = new \app\common\service\PayNineService($platform);
        $result = $pay->create($order);

        $payinfo = [
            'type' => 'url',
            'pay_data' => [
                'url' => $result['order_data'],
            ],
            'order_id' => $order->id,
            'order_sn' => $order->pay_order_sn
        ];
        return $payinfo;

    }

    // entPay
    public function entPay($order, $platform)
    {
        $pay = new \app\common\service\PayEntService($platform);
        $result = $pay->create($order);

        $payinfo = [
            'type' => 'url',
            'pay_data' => [
                'url' => $result['data']['pay_pageurl'],
            ],
            'order_id' => $order->id,
            'order_sn' => $order->pay_order_sn
        ];
        return $payinfo;

    }

    // glPay
    public function glPay($order, $platform)
    {
        $pay = new \app\common\service\PayGlService($platform);
        $result = $pay->create($order);

        $payinfo = [
            'type' => 'url',
            'pay_data' => [
                'url' => $result['order_data'],
            ],
            'order_id' => $order->id,
            'order_sn' => $order->pay_order_sn
        ];
        return $payinfo;

    }

    // 支付宝、微信支付
    public function wechatAlipay($order, $paytype, $platform)
    {
        // 接下来 获取第三方支付信息
        $order_data = [
            'out_trade_no' => $order->pay_order_sn,
            'total_fee' => $order->total_price,
        ];

        $notify_url = rtrim(request()->domain(), '/').'/api/order/notify/paytype/'.$paytype.'/platform/'.$platform;
        $pay = new \app\common\service\PayService($paytype, $platform, $notify_url, 'pay');
         $result = $pay->create($order_data);
         if ($platform == 'App') {
             $result = $result->getContent();
         }
         if ($platform == 'H5' && $paytype == 'wechat') {
             $result = $result->getContent();
         }

        $payinfo = [
            'pay_data' => $result ?? $order_data,
            'pay_action' => $pay->method,
        ];
        return $payinfo;
    }

    /**
     * 支付回调
     * {"tradeResult":"1","oriAmount":"100.00","amount":"100.00","mchId":"600001002","orderNo":"7244543003667105",
     * "mchOrderNo":"2022041519155314103","merRetMsg":"qepay","sign":"130b365d1fca3baae6ba05e6329cbd69","signType":"MD5",
     * "orderDate":"2022-04-15 19:15:53","paytype":"qepay","platform":"620"}
     */
    public function paynotify($params)
    {
        $paytype = $params['paytype'];
        $platform = $params['platform'];

        if ($paytype == 'qepay') {
            if (isset($params['tradeResult']) && $params['tradeResult'] == 1) {
                $pay = new \app\common\service\PayQeService($platform);
                if ($pay->validateSignByKey($params) === true) {
                    $this->pay_success($params['mchOrderNo'], $params['orderNo'], $params['amount'], $params);

                    return 'success';
                }
            }
        } elseif ($paytype == 'bxpay') {
            $pay = new \app\common\service\PayBxService($platform);
//            print_r($params);
            if ($params['orderStatus'] == 1 && $pay->validateSignByKey($params) === true) {
                $this->pay_success($params['orderId'], '', $params['amount'], $params);

                return 'SUCCESS';
            }
        } elseif ($paytype == 'ninepay') {
            $pay = new \app\common\service\PayNineService($platform);
            if ($params['status'] == 'success' && $pay->validateSignByKey($params) === true) {
                $this->pay_success($params['order_no'], '', $params['order_amount'], $params);

                return 'ok';
            }
        } elseif ($paytype == 'entpay') {
            $pay = new \app\common\service\PayEntService($platform);
            if ($params['status'] == 1 && $pay->validateSignByKey($params) === true) {
                $this->pay_success($params['order_sn'], $params['pt_order_sn'], $params['amount'], $params);

                return 'success';
            }
        } elseif ($paytype == 'glpay') {
//            file_put_contents("params.txt",$params['mer_order_no']);
            $pay = new \app\common\service\PayGlService();
            if ($params['status'] == "SUCCESS") {
                $this->pay_success($params['mer_order_no'], $params['order_no'], $params['pay_amount'], $params);
                return 'SUCCESS';
            }
        }

        return 'fail';
    }

    /**
     * 支付回调
     * @return [type] [description]
     */
    public function notify()
    {
        $paytype = request()->param('paytype', 'wechat');
        $platform = request()->param('platform', 'wxOfficialAccount');

        $pay = new \app\common\service\PayService($paytype, $platform, '', 'notify');
        $result = $pay->notify(function ($data, $pay) use ($paytype, $platform) {
            addNotifyLog('wxpay', $data->all());
            try {
                $out_trade_no = $data['out_trade_no'];
                $out_refund_no = $data['out_biz_no'] ?? '';
                // 判断是否是支付宝退款（支付宝退款成功会通知该接口）
                if ($paytype == 'alipay'    // 支付宝支付
                    && $data['notify_type'] == 'trade_status_sync'      // 同步交易状态
                    && $data['trade_status'] == 'TRADE_CLOSED'          // 交易关闭
                    && $out_refund_no                                   // 退款单号
                ) {
                    // 退款回调
                    $this->refund_success($out_trade_no, $out_refund_no, $data->all());
                    return $pay->success()->send();
                }
                // 判断支付宝微信是否是支付成功状态，如果不是，直接返回响应
                if ($paytype == 'alipay' && $data['trade_status'] != 'TRADE_SUCCESS') {
                    // 不是交易成功的通知，直接返回成功
                    return $pay->success()->send();
                }
                if ($paytype == 'wechat' && ($data['result_code'] != 'SUCCESS' || $data['return_code'] != 'SUCCESS')) {
                    // 微信交易未成功，返回 false，让微信再次通知
                    return false;
                }

                // 支付成功流程
                $pay_fee = $paytype == 'alipay' ? $data['total_amount'] : $data['total_fee'] / 100;

                //你可以在此编写订单逻辑
                $this->pay_success($data['out_trade_no'], ($paytype == 'alipay' ? $data['trade_no'] : $data['transaction_id']), $pay_fee, $data->all());

                return $pay->success()->send();
            } catch (\Exception $e) {
//                Log::write('notifyx-error:' . json_encode($e->getMessage()));
                addNotifyLog('wxpay', $e->getMessage());
                return false;
            }
        });

        return $result;
    }

    /**
     * 查询订单状态
     * @param $order_id
     */
    public function findOrder($orderData, $type=null)
    {
        $order = $this->find($orderData->order_id);
        $pay = new \app\common\service\PayService($order->paytype, $order->platform, '', 'find');
        $result = $pay->findOrder(['out_trade_no'=>$order->pay_order_sn]);
        $data = $result->all();
        if (!isset($data['trade_state']) || $data['trade_state'] != 'SUCCESS') {
            $orderData->status = -2;
            $orderData->save();

            return false;
        }
        // 支付成功流程
        $pay_fee = $order->paytype == 'alipay' ? $data['total_amount'] : $data['total_fee'] / 100;
        //你可以在此编写订单逻辑
        $this->pay_success($data['out_trade_no'], ($order->paytype == 'alipay' ? $data['trade_no'] : $data['transaction_id']), $pay_fee, $result->all());

        return true;
    }

    /**
     * 余额支付
     */
    public function amountPay($order, $orderData)
    {
        $user = User::find($order->user_id);
        if ($user->money < $order->total_price) {
            throw new Exception(__('Money done to topup'));
        }

        Db::startTrans();
        try {
            User::money(0-$order->total_price, $order->user_id, $orderData->product_title, 'consume', ['order_id'=>$orderData->id, 'pay_id'=>$order->id]);

            $this->pay_success($order->pay_order_sn, null, $order->total_price);

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception(__('Submit fail'));
        }
    }

    /**
     * 支付成功后事件
     * @param  string $order_sn   支付商户订单号
     * @param  string $trade_no   第三方订单号
     * @param  float $pay_fee    支付金额
     * @param  array  $notifyinfo 支付回调信息
     */
    public function pay_success($order_sn, $trade_no, $pay_fee, $notifyinfo=[])
    {
        $order = $this->where('pay_order_sn', $order_sn)->order('id desc')->find();
        if (empty($order)) {
            return false;
        } elseif ($order->status != 'nopay') {
            return true;
        }
        Db::startTrans();
        try {
            $order->pay_price = $pay_fee;
            $order->trade_no = $trade_no;
            $order->status = 'payed';
            $order->pay_time = time();
            $order->notify_json = is_array($notifyinfo) ? json_encode($notifyinfo) : $notifyinfo;
            $result = $order->save();
            if ($result === false) {
                return false;
            }
            if ($order['type'] == 'topup') {
                $result = (new OrderTopup())->paySuccess($order->id, $order_sn, $pay_fee, $order->paytype);
            } elseif ($order['type'] == 'product') {
                $result = (new OrderProduct())->paySuccess($order->id, $order_sn, $pay_fee, $order->paytype);
            }

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception("支付信息获取失败,请重新提交");
        }
        return $result ?? true;
    }

    /**
     * 退款申请
     * @param  array $refund    退款信息
     * @param  array $orderData 订单信息
     * @param  string $type      订单类型:service=服务订单
     */
    public function refund($orderData=null, $type=null)
    {
        $orderPay = self::find($orderData['order_id']);
        if (empty($orderPay)) {
            throw new Exception("退款失败,支付订单不存在");
        }

        if ($orderPay->paytype == 'wechat' || $orderPay->paytype == 'alipay') {
            // 退款数据
            $order_data = [
                'out_trade_no' => $orderPay['pay_order_sn']
            ];

            if ($orderPay->paytype == 'wechat') {
                $total_fee = $orderPay->total_price * 100;
                $refund_fee = $orderPay->pay_price * 100;

                $order_data = array_merge($order_data, [
                    'out_refund_no' => $orderData->refund_sn,
                    'total_fee' => $total_fee,
                    'refund_fee' => $refund_fee,
                    'refund_desc' => $orderData->refund_reason,
                ]);
            } else {
                $order_data = array_merge($order_data, [
                    'out_request_no' => $orderData->refund_sn,
                    'refund_amount' => $orderData->refund_price,
                ]);
            }

            $notify_url = rtrim(request()->domain(), '/') . '/api/order/notifyr';
            $pay = new \app\common\service\PayService($orderPay->paytype, $orderPay->platform, $notify_url, 'refund');
            $result = $pay->refund($order_data)->all();
            if ($orderPay->paytype == 'wechat') {
                // 微信通知回调 pay->notifyr
                if ($result['return_code'] == 'SUCCESS' && $result['result_code'] == 'SUCCESS') {
                    if ($orderPay['type'] == 'goods') {
//                        $orderData->refund_status = 'traning';
//                        $orderData->save();
                        OrderGoods::refund_success($orderData->refund_sn, $result);
                    }
                    return true;
                } else {
                    throw new \Exception($result['return_msg']);
                }
            } else {
                // 支付宝通知回调 pay->notifyx
                if ($result['code'] == "10000") {
                    return true;
                } else {
                    throw new \Exception($result['msg']);
                }
            }
        }
    }

    public function notifyr()
    {
        return 'success';
//        Log::write('notifyreturn-comein:');

        $paytype = request()->param('paytype', 'wechat');
        $platform = request()->param('platform', 'wxOfficialAccount');

        $pay = new \app\common\service\PayService($paytype, $platform, '', 'refund_notify');
        $result = $pay->notifyRefund(function ($data, $pay) use ($paytype, $platform) {
            addNotifyLog('wxrefund', $data->all());
            try {
                $out_refund_no = $data['out_refund_no'];
                $out_trade_no = $data['out_trade_no'];

                // 退款
                $this->refund_success($out_trade_no, $out_refund_no, $data->all());
                return 'success';
            } catch (\Exception $e) {
                Log::write('notifyreturn-error:' . json_encode($e->getMessage()));
            }
        });

        return $result;
    }

    /**
     * 退款成功后事件
     * @param  string $order_sn   支付商户订单号
     * @param  string $refund_sn   退款订单号
     * @param  array  $notifyinfo 支付回调信息
     */
    public function refund_success($order_sn, $refund_sn, $notifyinfo=[])
    {
        $orderRefund = OrderRefund::where('refund_sn', $refund_sn)->order('id desc')->find();
        if (empty($orderRefund)) {
            return false;
        } elseif ($orderRefund->status != 'ing') {
            return true;
        }
        Db::startTrans();
        try {
            $orderRefund->status = 'success';
            $orderRefund->refund_time = time();
            $orderRefund->notify_json = is_array($notifyinfo) ? json_encode($notifyinfo) : $notifyinfo;
            $result = $orderRefund->save();
            if ($result === false) {
                return false;
            }
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception("支付信息获取失败,请重新提交");
        }
        return $result ?? true;
    }
}

