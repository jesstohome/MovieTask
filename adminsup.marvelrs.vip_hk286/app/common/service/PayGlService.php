<?php
namespace app\common\service;
use app\exception\Exception;
use PhpOffice\PhpSpreadsheet\RichText\Run;
use think\db\exception\DbEventException;
use think\db\Where;
use think\facade\Db;
use think\route\Rule;

class PayGlService
{
    protected $config = [
        'pay_url' => 'https://cnmss.lryok.com/ty/orderPay',
        'cash_url' => 'https://sruis.lryok.com/withdraw/singleOrder',
        'cash_query_url' => 'https://sruis.lryok.com/withdraw/singleQuery',
        'mch_query_url' => 'https://sruis.lryok.com/withdraw/balanceQuery',
        'mch_id' => '861100000012206',  //商户号替换成自己的
        'md5_key'=>'2F43EED2B1636975A968BF0B225026DF', //Md5密匙替换成自己
        'mch_public_key' => 'MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQC1m0u25P98sQA1k9qc9hAc7Ls/U7DbxpipYq171r42gxR/CvFVAuoQnpkR5Xgqb8BQwcQJfBwCrTLqgRoGfwN9zBohEYPaJ8SPJjAvm1kBVvWSL4H2YKJqxL+7VbqtpJ6C2CaYsTRRx04HSD9nj4EGkKTsQ35zOk4vytLSk1w+JQIDAQAB',  //商户公钥替换自己的

        'mch_private_key' => 'MIICdwIBADANBgkqhkiG9w0BAQEFAASCAmEwggJdAgEAAoGBALWbS7bk/3yxADWT2pz2EBzsuz9TsNvGmKlirXvWvjaDFH8K8VUC6hCemRHleCpvwFDBxAl8HAKtMuqBGgZ/A33MGiERg9onxI8mMC+bWQFW9ZIvgfZgomrEv7tVuq2knoLYJpixNFHHTgdIP2ePgQaQpOxDfnM6Ti/K0tKTXD4lAgMBAAECgYEAgGe3Vy//PSjhXwCVuBl7NxhjJNmF2T9IPavZwhAKGf0Ahvszu8n9uZaJ4E+BcW/maLM4awRnwbS4pXp27lTsH9l2lUUSQ3GpsA6NL9MsUqbLczfWsRBF1l4oWK34NSMCckV46uqFcWBATiA4kYRJ0S1bRd+Bwdo6HPTpzUJRFUECQQDwSWw4A/1wyADKv1qV4GdHIsJ+NEqo7EVfmPpPJGtdVreEeC2BhbmE7o6SHz/RuPRYOD2lHIPuWqA2SrORF8a5AkEAwXuGFH50wLnJevq/KfocaiaIB/aQh/lJ71zKjzpjrHBIXFC1OCTM2CWxZCLob3qslTxYjUId0Gjz24TZf1T8zQJAE6btoucwozi4V9yum/NufvLo1UmRkZ9BTUBFuJNR9KBTAhKSJjW5ppWcM3c60Pw/f7eZ0xcx8xyWXdpeNU+sgQJAV9Xz8KnX5wZw6VucHTpmW+pSJwtQYepSHlBJxOwFA+uVbhNVsb9DH309IvCWBMX0Q2u556b0UgDTc/zDoIK8oQJBALs36MYAIEXCb2bZvmq89T/tkepTKTF2y7DldKi5dtrRd9tdr3A6dzieOmmm1MWv6Mckiu11KspubYsuBBw9IJ0=',  //商户私钥替换自己的
        'platform' => [
            0
        ],
    ];

    public function __construct($platform = 0, $type = 'pay', $config=[])
    {
        //$this->platform = $platform;
        $this->notify_url = request()->domain().'/api/order/paynotify/paytype/glpay/platform/'.$platform;
        $this->wnotify_url = request()->domain().'/api/order/cashnotify/paytype/glpay';

    }
    public function create($order)
    {
        $data['mer_no'] = $this->config['mch_id'];
        $data['mer_order_no'] = $order['pay_order_sn'];
        $data['pname'] = 'name';
        $data['pemail'] = 'test@mail.com';
        $data['phone'] = '13122336688';//限制只能为数字号码
        $data['order_amount'] = $order['total_price'];
        $data['ccy_no'] = 'MXN';
        $data['busi_code'] = "100701"; //支付编码
        $data['notifyUrl'] = $this->notify_url; //回调地址
        $data['pageUrl'] = '1'; //跳转地址
        $data=$this->encrypt($data);

        $data=json_encode($data, JSON_UNESCAPED_UNICODE);
        $result = json_decode($this->globalpay_http_post_res_json($this->config['pay_url'],$data), true);
        if ($result['status'] != 'SUCCESS' || $result['err_code'] != 1) {
            throw new Exception( $result['err_msg'] ?? __('Payinfo get fail'));
        }
        return $result;
    }
    //代付
    public function withdraw($order)
    {
//        $available_amount = $this->mchQuery();
//        if ($available_amount < $order['get_price']) {
//            return '商户可用余额不足';
//        }

        $data['mer_no'] = $this->config['mch_id'];
        $data['mer_order_no'] = $order['order_sn'];
        $data['acc_no'] = $order['account'];
        $data['acc_name'] = 'user';
        $data['ccy_no'] = 'MXN';
        $data['order_amount'] = $order['get_price'];
        $data['bank_code'] = $order['bank_code']; //银行编码
        $data['mobile_no'] = '13122336688';//限制只能为数字号码
        $data['summary'] = 'cash';##备注
        $data['notifyUrl'] = $this->wnotify_url;//回调地址 代付成功失败都走回调
        $data['pageUrl'] = '1';
        $data=$this->encrypt($data);
        $data=json_encode($data, JSON_UNESCAPED_UNICODE);
//        dd($data);
        $result = json_decode($this->globalpay_http_post_res_json($this->config['cash_url'],$data), true);

        if ($result['status'] != "SUCCESS"){
            return $result['err_msg'] ?? '代付提交失败';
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
            'mer_no' => $this->config['mch_id'],
            'mer_order_no' => $order['order_sn'],
            'order_no' => $order['trade_no'],
            'request_no' => date('YmdHis').substr(implode(NULL, array_map('ord', str_split(substr(uniqid(), 7, 13), 1))), 0, 8),
            'request_time' => date('YmdHis'),
        ];

        $data = $this->encrypt($data);

        $data = json_encode($data, JSON_UNESCAPED_UNICODE);
        $result = json_decode($this->globalpay_http_post_res_json($this->config['cash_query_url'], $data), true);

        if ($result['query_status'] != 'SUCCESS') {
            return $result['query_err_msg'] ?? '代付查询失败';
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
        $data['sign'] = $this->encrypt($data);
        $data['sign_type'] = 'MD5';

        $result = $this->globalpay_http_post_res_json($this->config['mch_query_url'], $data);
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


    //解密
    function decrypt($data){
        ksort($data);
        $toSign ='';
        foreach($data as $key=>$value){
            if(strcmp($key, 'sign')!= 0  && $value!=''){
                $toSign .= $key.'='.$value.'&';
            }
        }

        $str = rtrim($toSign,'&');

        $encrypted = '';
        //替换自己的公钥
        $pem = chunk_split( $this->config['mch_public_key'],64, "\n");
        $pem = "-----BEGIN PUBLIC KEY-----\n" . $pem . "-----END PUBLIC KEY-----\n";
        $publickey = openssl_pkey_get_public($pem);

        $base64=str_replace(array('-', '_'), array('+', '/'), $data['sign']);

        $crypto = '';
        foreach(str_split(base64_decode($base64), 128) as $chunk) {
            openssl_public_decrypt($chunk,$decrypted,$publickey);
            $crypto .= $decrypted;
        }

        if($str != $crypto){
            exit('sign fail');
        }

    }
    //支付加密
    function encrypt($data){
        ksort($data);
        $str = '';
        foreach ($data as $k => $v){
            if(!empty($v)){
                $str .=(string) $k.'='.$v.'&';
            }
        }
        $str = rtrim($str,'&');
        $encrypted = '';
        //替换成自己的私钥
        $pem = chunk_split($this->config['mch_private_key'], 64, "\n");
        $pem = "-----BEGIN PRIVATE KEY-----\n" . $pem . "-----END PRIVATE KEY-----\n";
        $private_key = openssl_pkey_get_private($pem);
        $crypto = '';
        foreach (str_split($str, 117) as $chunk) {
            openssl_private_encrypt($chunk, $encryptData, $private_key);
            $crypto .= $encryptData;
        }
        $encrypted = base64_encode($crypto);
        $encrypted = str_replace(array('+','/','='),array('-','_',''),$encrypted);

        $data['sign']=$encrypted;
        return $data;
    }
    //请求
    function globalpay_http_post_res_json($url, $postData)
    {
        $options = array(
            'http' => array(
                'method' => 'POST',
                'header' => 'Content-type:application/json',
                'content' => $postData,
                'timeout' => 15 * 60 // 超时时间（单位:s）
            )
        );
        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        return $result;
    }
    //生成查询签名
    function makeMd5Sign($data){
        global $md5_key;
        ksort($data);
        $str = '';
        foreach ($data as $k => $v){
            if(!empty($v)){
                $str .=(string) $k.'='.$v.'&';
            }
        }
        $str = rtrim($str,'&');
        $str .='&key='.$md5_key;
        //加密
        $sign = md5($str);
        return $sign;

    }
}