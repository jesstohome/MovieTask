<?php

namespace app\common\service;

use app\exception\Exception;

class PayNineService
{
    protected $platform;
    protected $notify_url;
    protected $wnotify_url;
    protected $config = [
        'pay_url' => 'http://www.ninepay.net/gateway/',
        'cash_url' => 'https://pay.speedlyp.com/api/withdrawal/order/add',
        'cash_query_url' => 'https://pay.speedlyp.com/api/withdrawal/order/check',
        'mch_query_url' => 'https://pay.speedlyp.com/api/merchant/balance',
        'mch_id' => '11119', // 商户号
        'mch_key' => '923ea838db8cb7ad42c3bb5067d02133', // 密钥
        'platforms' => [  // 支付类型
            18002,          // '巴西 Pix',
        ],
        'page_url' => ''   // 支付成功后跳转页面
    ];

    public function __construct($platform = '', $type = 'pay', $config=[])
    {
        $this->platform = $platform;
        $this->notify_url = request()->domain().'/api/order/paynotify/paytype/ninepay/platform/'.$platform;
        $this->wnotify_url = request()->domain().'/api/order/cashnotify/paytype/bxpay';

        $this->setPaymentConfig($type, $config);
    }

    private function setPaymentConfig($type, $config=[])
    {
        // 如果是支付，并且不是 复制地址的支付宝支付
        if ($type == 'pay' && !in_array($this->platform, $this->config['platforms'])) {
            throw new Exception(__('Platform sufficient'));
        }

        $this->config = array_merge($this->config, $config);
        $this->config['notify_url'] = $this->notify_url;
        $this->config['wnotify_url'] = $this->wnotify_url;
//        $this->config['page_url'] = request()->domain().'/h5/index.html#/pages/my/up_log';
    }

    /**
     * 创建支付订单
     * @param $order
     */
    public function create($order)
    {
        $data = [
            'paytypecode'  => $this->platform, // 支付类型
            'mer_no'       => $this->config['mch_id'], // 商户号
            'order_amount' => $order['total_price'], // 金额
            'order_no'     => $order['pay_order_sn'], // 订单号
            'payname'      => 'test',//$order['payname'], // 姓名
            'payemail'     => '123@163.com',//$order['payemail'], // 邮箱
            'payphone'     => '123',//$order['payphone'], // 手机号
            'currency'     => 'BRL', // 币种
            'method'       => 'trade.create', // 通信类型 固定值
            'returnurl'    => $this->config['notify_url'],
        ];
        $data['sign'] = $this->sign($data);
        $result = $this->http_post_res($this->config['pay_url'], $data);

        if ($result['status'] != 'success' || $result['order_no'] != $order['pay_order_sn']) {
            throw new Exception( $result['status_mes'] ?? __('Payinfo get fail'));
        }

        return $result;
    }


    /**
     * 查询订单
     * @param $order
     * @return void
     */
    public function orderQuery($order)
    {
        $data = [
            'mer_no'       => $this->config['mch_id'], // 商户号
            'order_no'     => $order['pay_order_sn'], // 订单号
            'method'       => 'trade.create', // 通信类型 固定值
        ];
        $data['sign'] = $this->sign($data);
        $result = $this->http_post_res($this->config['pay_url'], $data);

        if ($result['checkstatus'] != 'success'){
            return false;
        }
        return true;
    }

    /**
     * 代付
     * @return void
     */
    public function withdraw($order)
    {
        $available_amount = $this->mchQuery();
        if ($available_amount < $order['get_price']) {
            return '商户可用余额不足';
        }

        $data = [
            'merchantId' => $this->config['mch_id'],
//            'merchantId' => '10002',
            'bankNumber' => 'pix', // 固定位pix
            'amount' => $order['get_price'],
            'orderId' => $order['order_sn'],
            'accountNumber' => $order['account']
        ];
        $data['sign'] = $this->sign($data);
        $data['bankName'] = 'pix';
        $data['name'] = $order['name'] ?? 'Name';
        $data['accountType'] = 'CPF';
        $data['notifyUrl'] = $this->config['wnotify_url'];

        $result = $this->http_post_res($this->config['cash_url'], $data);

        if ($result['status'] != 0) {
            return $result['message'] ?? __('代付提交失败');
        }

        return true;
    }

    /**
     * 代付查询
     * @param $order
     * @return void
     */
    public function cashQuery($order)
    {
        $data = [
            'merchantId' => $this->config['mch_id'],
//            'merchantId' => '10002',
            'orderId' => $order['order_sn'],
        ];
        $data['sign'] = $this->sign($data);
        $result = $this->http_post_res($this->config['cash_query_url'], $data);

//        print_r($result);exit();
        if ($result['status'] != 0) {
            return $result['message'] ?? __('代付查询失败');
        }

        return (new \app\common\model\OrderCash())->cash_success($result['data']['orderId'], null, $result['data']['transferStatus'] == 2 ? 'success' : 'fail', $result);
    }

    /**
     * 代付 商户余额查询
     * @param $data
     * @return string
     */
    public function mchQuery()
    {
        $data = [
            'merchantId' => $this->config['mch_id'],
//            'merchantId' => '10002',
        ];
        $data['sign'] = $this->sign($data);
        $result = $this->http_post_res($this->config['mch_query_url'], $data);
        if ($result['status'] != 0) {
            return $result['message'] ?? __('商户余额查询失败');
        }
        return $result['data']['available_amount'];
    }

    // 生成签名
    public function sign($data) {
        ksort($data);
        $signData = [];
        foreach ($data as $key => $val) {
            if ($val) {
                $signData[] = $key.'='.$val;
            }
        }
        $signSource = implode('&', $signData);
        if (!empty($this->config['mch_key'])) {
            $signSource = $signSource.$this->config['mch_key'];
        }
//        echo "\n".$signSource."\n";
        return md5($signSource);
    }

    // 判断签名是否正确
    public function validateSignByKey($data) {
        $signData = [
            'mer_no' => $this->config['mch_id'],
            'order_no' => $data['order_no'],
            'paytypecode' => $data['paytypecode'],
            'order_amount' => $data['order_amount'],
            'order_realityamount' => $data['order_realityamount'],
            'status' => $data['status'],
            'sys_no' => $data['sys_no'],
        ];
        $signkey = $this->sign($signData);
//        exit($signkey);
        return $signkey == $data['sign'] ? true : false;
    }

    // 判断签名是否正确
    public function validateCashSignByKey($data) {
        $signData = [
            'amount' => $data['amount'],
            'orderId' => $data['orderId'],
            'transferStatus' => $data['transferStatus'],
        ];
        $signkey = $this->sign($signData);
        return $signkey == $data['sign'] ? true : false;
    }

    public function http_post_res($url, $data)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_AUTOREFERER, 1);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 4);
        curl_setopt($ch, CURLOPT_ENCODING, "");
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 5.1; zh-CN) AppleWebKit/535.12 (KHTML, like Gecko) Chrome/22.0.1229.79 Safari/535.12");
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        $output = curl_exec($ch);
        curl_close($ch);

        return json_decode($output, true);
    }

    public static function convToGBK($str) {
        if( mb_detect_encoding($str,"UTF-8, ISO-8859-1, GBK")!="UTF-8" ) {
            return  iconv("utf-8","gbk",$str);
        } else {
            return $str;
        }
    }
}
