<?php

namespace app\common\service;

use Yansongda\Pay\Pay;
use Yansongda\Pay\Log;
use app\exception\Exception;

class PayService
{
    protected $config;
    protected $platform;
    protected $paytype;
    protected $notify_url;
    public $method;

    public function __construct($paytype, $platform = '', $notify_url = '', $type = 'pay', $config=[])
    {
        $this->platform = $platform;
        $this->paytype = $paytype;
        $this->notify_url = $notify_url;
        $this->type = $type;

        $this->setPaymentConfig($config);
    }

    private function setPaymentConfig($config=[])
    {
        $paytypeConfig = config('api.'.$this->paytype.'_pay');

        // 如果是支付，并且不是 复制地址的支付宝支付
        if ($this->type == 'pay' && $this->platform != 'url' && !in_array($this->platform, $paytypeConfig['platform'])) {
            new Exception(__('Platform sufficient'));
        }

        $this->config = array_merge($paytypeConfig, $config);
        $this->config['notify_url'] = $this->notify_url;

        // if ($this->paytype === 'wechat') {
            // 根据不同平台设置相应的 appid
            // $this->setWechatAppId();
        // }

        // 设置支付证书路径
        $this->setCert();
    }

    private function setWechatAppId()
    {
        switch ($this->platform) {
            case 'wxOfficialAccount':
                $platformConfig = json_decode(\addons\shopro\model\Config::get(['name' => $this->platform])->value, true);
                if (isset($this->config['mode']) && $this->config['mode'] === 'service') {
                    $this->config['sub_app_id'] = $platformConfig['app_id'];
                } else {
                    $this->config['app_id'] = $platformConfig['app_id'];
                }
                break;
            case 'wxMiniProgram':
                $platformConfig = json_decode(\addons\shopro\model\Config::get(['name' => $this->platform])->value, true);
                if (isset($this->config['mode']) && $this->config['mode'] === 'service') {
                    $this->config['sub_miniapp_id'] = $platformConfig['app_id'];
                    // $this->config['sub_app_id'] = $platformConfig['app_id'];
                } else {
                    $this->config['miniapp_id'] = $platformConfig['miniapp_id'];
                    $this->config['app_id'] = $platformConfig['app_id'];        // 小程序微信企业付款
                }
                break;
            case 'H5':
                $platformConfig = json_decode(\addons\shopro\model\Config::get(['name' => $this->platform])->value, true);
                if (isset($this->config['mode']) && $this->config['mode'] === 'service') {
                    $this->config['sub_app_id'] = $platformConfig['app_id'];
                } else {
                    $this->config['app_id'] = $platformConfig['app_id'];
                }
                break;
            case 'App':
                $platformConfig = json_decode(\addons\shopro\model\Config::get(['name' => 'App'])->value, true);
                if (isset($this->config['mode']) && $this->config['mode'] === 'service') {
                    $this->config['sub_appid'] = $platformConfig['app_id'];
                    $this->config['sub_app_id'] = $platformConfig['app_id'];
                } else {
                    $this->config['appid'] = $platformConfig['app_id'];         // 微信 App 支付使用这个
                    $this->config['app_id'] = $platformConfig['app_id'];        // 微信 App 支付退款使用的是这个
                }

                break;
        }
    }


    // 处理证书路径
    private function setCert()
    {
        // 处理证书路径
        if ($this->paytype == 'wechat') {
            // 微信支付证书
            $this->config['cert_client'] = str_replace('\\', '/', root_path('public')) . $this->config['cert_client'];
            $this->config['cert_key'] = str_replace('\\', '/', root_path('public')) . $this->config['cert_key'];
        } else {
            // 支付宝证书路径
            $end = substr($this->config['ali_public_key'], -4);
            if ($end == '.crt') {
                $this->config['ali_public_key'] = str_replace('\\', '/', root_path('public')) . $this->config['ali_public_key'];
            }
            $this->config['app_cert_public_key'] = str_replace('\\', '/', root_path('public')) . $this->config['app_cert_public_key'];
            $this->config['alipay_root_cert'] = str_replace('\\', '/', root_path('public')) . $this->config['alipay_root_cert'];
        }
    }


    private function setPaymentMethod()
    {
        $method = [
            'wechat' => [
                'wxOfficialAccount' => 'mp',   //公众号支付 Collection
                'wxMiniProgram' => 'miniapp', //小程序支付
                'H5' => 'wap', //手机网站支付 Response
                'App' => 'app' //APP 支付 JsonResponse
            ],
            'alipay' => [
                'wxOfficialAccount' => 'wap',   //手机网站支付 Response
                'wxMiniProgram' => 'wap', //小程序支付
                'H5' => 'wap', //手机网站支付 Response
                'url' => 'wap', //手机网站支付 Response
                'App' => 'app' //APP 支付 JsonResponse
            ],
        ];

        $this->method = $method[$this->paytype][$this->platform];
    }

    public function create($order)
    {
        // 设置支付方式
        $this->setPaymentMethod();

        $method = $this->method;
        switch ($this->paytype) {
            case 'wechat':
                if (isset($this->config['mode']) && $this->config['mode'] === 'service') {
                    $order['sub_openid'] = $order['openid'];
                    unset($order['openid']);
                }
                $order['total_fee'] = $order['total_fee'] * 100;
                $pay = Pay::wechat($this->config)->$method($order);

                break;
            case 'alipay':
                if (in_array($this->platform, ['wxOfficialAccount', 'wxMiniProgram', 'H5'])) {
                    // 返回支付宝支付链接
                    // $pay = request()->domain() . '/addons/shopro/pay/alipay?order_sn=' . $order['out_trade_no'];
                } else {
                    if ($this->method == 'wap') {
                        // 支付宝 wap 支付，增加 return_url
                        // 获取 h5 域名
                        $platformConfig = json_decode(\addons\shopro\model\Config::get(['name' => 'shopro'])->value, true);
                        // 如果域名存在，增加 return_url
                        if ($platformConfig && isset($platformConfig['domain'])) {
                            $start = substr($platformConfig['domain'], -1) == '/' ? "" : "/";
                            $this->config['return_url'] = $platformConfig['domain'] . $start . "pages/order/payment/result?orderSn=" . $order['out_trade_no'] . "&type=alipay&pay=1";
                        }
                    }

                    $pay = Pay::alipay($this->config)->$method($order);
                }

                break;
        }

        return $pay;
    }

    /**
     * 查找订单状态
     */
    public function findOrder ($order)
    {
        $pay = $this->getPay();
        $this->setPaymentMethod();

        $result = $pay->find($order, $this->method);

        return $result;
    }

    public function notify($callback)
    {
        $pay = $this->getPay();
        $result = false;
        try {
            $data = $pay->verify(); // 是的，验签就这么简单！
            $result = $callback($data, $pay);
        } catch (\Exception $e) {
             return $e->getMessage();
        }

        return $result;
    }


    public function refund($order_data)
    {
        $pay = $this->getPay();

        $order_data['type'] = $this->platform == 'wxMiniProgram' ? 'miniapp' : '';

        try {
            $result = $pay->refund($order_data);
        } catch (\Exception $e) {
            new Exception($e->getMessage());
            return $e->getMessage();
        }
        return $result;
    }


    public function notifyRefund($callback)
    {
        $pay = $this->getPay();

        try {
            $data = $pay->verify(null, true); // 是的，验签就这么简单！

            $result = $callback($data, $pay);
        } catch (\Exception $e) {
            return $e->getMessage();
        }

        return $result;
    }


    private function getPay()
    {
        switch ($this->paytype) {
            case 'wechat':
                $pay = Pay::wechat($this->config);
                break;
            case 'alipay':
                $pay = Pay::alipay($this->config);
                break;
            default:
                new Exception('支付方式不支持');
        }

        return $pay;
    }
}
