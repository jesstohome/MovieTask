<?php

namespace app\common\service;

use app\exception\Exception;

class PayEntService
{
    protected $platform;
    protected $notify_url;
    protected $wnotify_url;
    protected $config = [
        'pay_url' => 'https://e.entpay.org/api/pay/order', // 正式地址  https://e.entpay.org/api/pay/order
        'cash_url' => 'https://e.entpay.org/api/pay/collection', // 正式地址  https://e.entpay.org/api/pay/collection
        'cash_query_url' => 'https://e.entpay.org/api/query/collection',
        'mch_query_url' => '',
        'mch_id' => '101', // 商户号
        'mch_key' => '388c1f8093fdb8dd6e8b0d1276eec71c7a19e4f0',
        'cash_mch_key' => '388c1f8093fdb8dd6e8b0d1276eec71c7a19e4f0',
        'version' => '1.0',  // 版本号
        'sign_type' => 'MD5', // 加密方式
        'platforms' => [  // 支付类型
            0
        ],
        'page_url' => ''   // 支付成功后跳转页面
    ];

    public function __construct($platform = '0', $type = 'pay', $config=[])
    {
        $this->platform = $platform;
        $this->notify_url = request()->domain().'/api/order/paynotify/paytype/entpay/platform/'.$platform;
        $this->wnotify_url = request()->domain().'/api/order/cashnotify/paytype/entpay';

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

    public function create($order)
    {
        $data = [
            'merch_id' => $this->config['mch_id'],
            'payment_id' => 3,
            'order_sn' => $order['pay_order_sn'],
            'pay_type' => $this->platform,
            'amount' => $order['total_price'],
            'notify_url' => $this->config['notify_url'],
        ];
        $data['sign'] = $this->sign($data);
//        $data['sign_type'] = $this->config['sign_type'];
//        print_r(json_encode($data));

        $result = $this->http_post_res($this->config['pay_url'], $data);
//        print_r($result);exit();
//        {"tradeResult":"1","oriAmount":"100.00","tradeAmount":"100.00","mchId":"600001002","orderNo":"7244543003665626",
//          "mchOrderNo":"2022041518193513174","sign":"18df534607f25aecea5203818e8d9136","tradeMsg":"request success",
//          "signType":"MD5","orderDate":"2022-04-15 18:19:35",
//          "payInfo":"https://pay.pixcheap.com/pay.html?token=QXpJR09sTXhWMllHWWxRN1UyWURNZ0ExWEdRRE5RWm1YejRMWndzOFUyQT0=",
//          "respCode":"SUCCESS"}
        if ($result['msg'] != 'Successful' || $result['code'] != 1) {
            throw new Exception( $result['tradeMsg'] ?? __('Payinfo get fail'));
        }
//        $retSign = $result['sign'];
//        unset($result['sign']);
//        unset($result['signType']);
//        if ($retSign != $this->sign($result)) {
//            throw new Exception(__('Payinfo get fail'));
//        }
//        exit($this->sign($result));
        return $result;
    }

    /**
     * 代付
     * @return void
     */
    public function withdraw($order)
    {
//        $available_amount = $this->mchQuery();
//        if ($available_amount < $order['get_price']) {
//            return '商户可用余额不足';
//        }
        $data = [
            'merch_id' => $this->config['mch_id'],
            'payment_id' => 3,
            'order_sn' => $order['order_sn'],
            'amount' => intval($order['get_price']),
            'payer_account' => $order['account'],
            'payer_name' => $order['name'],
            'payer_bank' => $order['bank_code'],
            'notify_url' => $this->config['wnotify_url'],
        ];
        $data['sign'] = $this->sign($data, 'cash');
//        $data['sign_type'] = $this->config['sign_type'];
        $result = $this->http_post_res($this->config['cash_url'], $data);
//        {"signType":"MD5","sign":"6f1a430c39ef6254125024d468189ec0","respCode":"SUCCESS","mchId":"600001002",
//          "merTransferId":"WT2204181758923760","transferAmount":"12","applyDate":"2022-04-18 20:27:20","tradeNo":"6246028512",
//          "tradeResult":"0","errorMsg":null}
//        $result = json_decode('{"signType":"MD5","sign":"6f1a430c39ef6254125024d468189ec0","respCode":"SUCCESS","mchId":"600001002","merTransferId":"WT2204181758923760","transferAmount":"12","applyDate":"2022-04-18 20:27:20","tradeNo":"6246028512","tradeResult":"0","errorMsg":null}', true);
        if ($result['code'] != 1) {
            return $result['msg'] ?? '代付提交失败';
        }
//        $retSign = $result['sign'];
//        unset($result['sign']);
//        unset($result['signType']);
//        if ($retSign != $this->sign($result, 'cash')) {
//            return '代付提交异常';
//        }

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
            'merch_id' => $this->config['mch_id'],
//            'mch_id' => '600001002',
            'order_sn' => $order['order_sn'],
        ];

        $data['sign'] = $this->sign($data, 'cash');
        $result = $this->http_post_res($this->config['cash_query_url'], $data);
        if ($result['code'] != 1) {
            return $result['msg'] ?? '代付查询失败';
        }
//        print_r($result);
//        $retSign = $result['sign'];
//        unset($result['sign']);
//        unset($result['signType']);
//        echo "\n".$this->sign($result)."\n";
//        if ($retSign != $this->sign($result, 'cash')) {
//            return '代付查询异常';
//        }
        if (in_array($result['data'][0]['status'], [2,-2])) {
            return (new \app\common\model\OrderCash())->cash_success($result['data'][0]['order_sn'], $result['data'][0]['pt_order_sn'], $result['data'][0]['status'] == 2 ? 'success' : 'fail', $result);
        }
        return '：转账中。。。';
    }

    /**
     * 代付 商户余额查询
     * @param $data
     * @return string
     */
    public function mchQuery()
    {
        $data = [
            'mch_id' => $this->config['mch_id'],
        ];
        $data['sign'] = $this->sign($data, 'cash');
        $data['sign_type'] = 'MD5';

        $result = $this->http_post_res($this->config['mch_query_url'], $data);
//print_r($result);
        if ($result['respCode'] != 'SUCCESS') {
            throw new \Exception( $result['errorMsg'] ?? '商户余额查询失败');
        }
//        $retSign = $result['sign'];
//        unset($result['sign']);
//        unset($result['signType']);
//        exit($this->sign($result, 'cash'));
//        if ($retSign != $this->sign($result, 'cash')) {
//            throw new \Exception('商户余额查询失败');
//        }
        return $result['availableAmount'];
    }

    // 生成签名
    public function sign($data, $type='pay') {

        ksort($data);

        $signData = [];
        foreach ($data as $key => $val) {
            if ($val || $val == '0') {
                $signData[] = $key.'='.$val;
            }
        }
        $signSource = implode('&', $signData);
        if (!empty($this->config['mch_key'])) {
            $signSource = $signSource."&key=".($type == 'pay' ? $this->config['mch_key'] : $this->config['cash_mch_key']);
        }
//        if ($type == 'cash') {
//            echo $signSource."\n";
//        }
        return md5($signSource);
    }

    // 判断签名是否正确
    public function validateSignByKey($data) {
        $signData = [
            'order_sn' => $data['order_sn'],
            'pt_order_sn' => $data['pt_order_sn'],
            'amount' => $data['amount'],
            'time' => $data['time'],
            'status' => $data['status'],
        ];
        $signkey = $this->sign($signData);
        return $signkey == $data['sign'] ? true : false;
    }

    // 判断签名是否正确
    public function validateCashSignByKey($data) {
        $signData = [
            'order_sn' => $data['order_sn'],
            'pt_order_sn' => $data['pt_order_sn'],
            'amount' => $data['amount'],
            'time' => $data['time'],
            'status' => $data['status'],
            'msg' => $data['msg']
        ];
        $signkey = $this->sign($signData, 'cash');
//        echo $signkey;
        return $signkey == $data['sign'] ? true : false;
    }

    public function http_post($data)
    {
        $options = array(
            'http' => array(
                'method' => 'POST',
                'header' => 'Content-type:application/x-www-form-urlencoded',
                'header' => 'Content-Encoding : gzip',
                'content' => $data,
                'timeout' => 15 * 60
            )
        );
        $context = stream_context_create($options);
        $result = file_get_contents($this->config['pay_url'], false, $context);
        return $result;
    }

    public function http_post_res($url, $data)
    {
        $ch = curl_init();
        curl_setopt($ch,CURLOPT_URL, $url); //支付请求地址
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

//        $ch = curl_init();
//        curl_setopt($ch, CURLOPT_URL, $this->config['pay_url']);
//        curl_setopt($ch, CURLOPT_POST, 1);
//        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
//        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
//        curl_setopt($ch, CURLOPT_AUTOREFERER, 1);
//        curl_setopt($ch, CURLOPT_MAXREDIRS, 4);
//        curl_setopt($ch, CURLOPT_ENCODING, "");
//        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 5.1; zh-CN) AppleWebKit/535.12 (KHTML, like Gecko) Chrome/22.0.1229.79 Safari/535.12");
//        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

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
