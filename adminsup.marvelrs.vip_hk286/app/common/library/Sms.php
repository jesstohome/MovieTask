<?php
/**
 * *
 *  * ============================================================================
 *  * Created by PhpStorm.
 *  * User: Ice
 *  * 邮箱: ice@sbing.vip
 *  * 网址: https://sbing.vip
 *  * Date: 2019/9/19 下午4:21
 *  * ============================================================================.
 */

namespace app\common\library;

use think\facade\Event;

/**
 * 短信验证码类.
 */
class Sms
{
    /**
     * 验证码有效时长
     *
     * @var int
     */
    protected static $expire = 120;

    /**
     * 最大允许检测的次数.
     *
     * @var int
     */
    protected static $maxCheckNums = 10;

    /**
     * 获取最后一次手机发送的数据.
     *
     * @param int    $mobile 手机号
     * @param string $event  事件
     *
     * @return Sms
     */
    public static function get($mobile, $event = 'default')
    {
        $sms = \app\common\model\Sms::
        where(['mobile' => $mobile, 'event' => $event])
            ->order('id', 'DESC')
            ->find();
        Event::trigger('sms_get', $sms, true);

        return $sms ? $sms : null;
    }

    /**
     * 发送验证码
     *
     * @param int    $mobile 手机号
     * @param int    $code   验证码,为空时将自动生成4位数字
     * @param string $event  事件
     *
     * @return bool
     */
    public static function send($mobile, $code = null, $event = 'default')
    {
        $code = is_null($code) ? mt_rand(1000, 9999) : $code;
        $time = time();
        $ip = request()->ip();
        $sms = \app\common\model\Sms::create(['event' => $event, 'mobile' => $mobile, 'code' => $code, 'ip' => $ip, 'createtime' => $time]);
//            $result = Event::trigger('sms_send', $sms,true);
        $result = self::sendSms1($sms);
        if (! $result) {
            $sms->delete();
            return false;
        }

        return true;
    }

    /**
     * 发送通知.
     *
     * @param mixed  $mobile   手机号,多个以,分隔
     * @param string $msg      消息内容
     * @param string $template 消息模板
     * @param array  $data     模板变量
     *
     * @return bool
     */
    public static function notice($mobile, $msg = '', $template = null, $data = [])
    {
        $params = [
            'mobile'   => $mobile,
            'msg'      => $msg,
            'template' => $template,
            'data'     => $data,
        ];
        $result = Event::trigger('sms_notice', $params, true);

        return $result ? true : false;
    }

    /**
     * 校验验证码
     *
     * @param int    $mobile 手机号
     * @param int    $code   验证码
     * @param string $event  事件
     *
     * @return bool
     */
    public static function check($mobile, $code, $event = 'default')
    {
        $time = time() - self::$expire;
        $sms = \app\common\model\Sms::where(['mobile' => $mobile, 'event' => $event])
            ->order('id', 'DESC')
            ->find();
        if ($sms) {
            if ((is_numeric($sms['createtime']) ? $sms['createtime'] : strtotime($sms['createtime'])) > $time && $sms['times'] <= self::$maxCheckNums) {
                $correct = $code == $sms['code'];
                if (! $correct) {
                    $sms->times = $sms->times + 1;
                    $sms->save();

                    return false;
                } else {
                    $result = Event::trigger('sms_check', $sms, true);

                    return $result;
                }
            } else {
                // 过期则清空该手机验证码
                self::flush($mobile, $event);

                return false;
            }
        } else {
            return false;
        }
    }

    public static function sendSms1($sms)
    {
        $config = [
            'url' => 'http://47.242.85.7:9090/sms/batch/v2?',
            'appkey' => '1zsglF',
            'appsecret' => 'd3bepR',
            'appcode' => '1000',
        ];

        $smsTemplate = json_decode(sysconfig('other', 'sms_template'), true);
        $lang = request()->header('lang');
        $content = $smsTemplate[$lang] ?? $smsTemplate['en'];
        $content = str_replace(['{code}', "\n"], [$sms->code, ". "], $content);

        $params = [
            'appkey' => $config['appkey'],
            'appsecret' => $config['appsecret'],
            'appcode' => $config['appcode'],
            'phone' => str_replace('+', '', $sms['mobile']),
            'msg' => str_replace(' ', '+', $content)
        ];
        $paramArr = [];
        foreach ($params as $key => $val) {
            $paramArr[] = $key . '=' . $val;
        }
        $paramStr = implode('&', $paramArr);

        $result = self::curl_get($config['url']. $paramStr);

//        print_r($result);exit();
//        $result->res_code = $result['code'];
//        $result->desc = $result['desc'];
//        $result->uid = $result['uid'];
//        $result->save();

        if ($result['code'] == '00000') {
            return true;
        }
        return false;
    }

    /**
     * 发送短信
     * @param $sms
     * @return void
     */
    public static function sendSms($sms)
    {
        $config = [
            'account' => '13874111234',
            'password' => 'q1234567',
            'api_url' => 'http://api.wftqm.com/api/sms/mtsend',
            'appkey' => 'MrDynjmL',
            'secretkey' => 'ApWWEQq7',
        ];
        $smsTemplate = json_decode(sysconfig('other', 'sms_template'), true);
        $lang = request()->header('lang');
        $content = $smsTemplate[$lang] ?? $smsTemplate['en'];
        $content = str_replace('{code}', $sms->code, $content);

        $params = [
            'appkey' => $config['appkey'],
            'secretkey' => $config['secretkey'],
            'phone' => $sms->mobile,
            'content' => $content,
        ];

        $result = self::http_post($config['api_url'], $params);
        if ($result['code'] == 0) {
            return true;
        }
        return false;
    }

    /**
     * 清空指定手机号验证码
     *
     * @param int    $mobile 手机号
     * @param string $event  事件
     *
     * @return bool
     */
    public static function flush($mobile, $event = 'default')
    {
        \app\common\model\Sms::
        where(['mobile' => $mobile, 'event' => $event])
            ->delete();
        Event::trigger('sms_flush');

        return true;
    }

    public static function http_post($url, $data)
    {
        $ch = curl_init();
        curl_setopt($ch,CURLOPT_URL, $url); //支付请求地址
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($ch);
        curl_close($ch);

        return json_decode($output, true);
    }

    /*
     * curl_get获取数据
     * */
    public static function curl_get($url,$data=[]){
        if($url == "" ){
            return false;
        }
        if ($data) {
            $url = $url.'?'.http_build_query($data);
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true) ;
        curl_setopt($ch, CURLOPT_URL, $url);
        //参数为1表示传输数据，为0表示直接输出显示。
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        //参数为0表示不带头文件，为1表示带头文件
        curl_setopt($ch, CURLOPT_HEADER,0);
        // 关闭SSL验证
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $output = curl_exec($ch);
        if(curl_exec($ch) === false){
            echo 'Curl error: ' . curl_error($ch);
        }
        curl_close($ch);
        return json_decode($output, true);
    }
}
