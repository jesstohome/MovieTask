<?php

namespace app\api\controller;

use app\common\model\User;
use think\facade\Event;
use \think\facade\Validate;
use app\common\controller\Api;
use app\common\library\Sms as Smslib;

/**
 * 手机短信接口.
 */
class Sms extends Api
{
    protected $noNeedLogin = '*';
    protected $noNeedRight = '*';

    /**
     * 发送验证码
     *
     * @param string $mobile 手机号
     * @param string $event  事件名称
     */
    public function send()
    {
        $mobile = $this->request->param('mobile');
        $event = $this->request->param('event');
        $noncestr = $this->request->param('noncestr/s', null);
        $event = $event ? $event : 'register';

//        if (! $mobile || ! Validate::regex($mobile, "^1\d{10}$")) {
//            $this->error(__('手机号不正确'));
//        }
//        $astoken = session('sms-astoken');
//        if (!$noncestr || !$astoken || $noncestr != md5(md5(substr($astoken['salt'], 2, 4).substr($mobile, 3, 5)).$event) || $astoken['nums'] > 10) {
//            $data['cookiea'] = cookie('PHPSESSID');
//            $data['astoken'] = json_encode($astoken);
//            $data['noncestr'] = md5(md5(substr($astoken['salt'], 2, 4).substr($mobile, 3, 5)).$event);
////            $this->error(__('发送失败,请联系技术客服'), IS_DEVE ? $data : null);
//        }
        $last = Smslib::get($mobile, $event);
        if ($l