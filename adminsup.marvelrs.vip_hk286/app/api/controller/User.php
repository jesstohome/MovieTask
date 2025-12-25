<?php

namespace app\api\controller;

use fast\Random;
use think\facade\Cache;
use think\facade\Validate;
use app\common\library\Ems;
use app\common\library\Sms;
use app\common\controller\Api;
use app\admin\model\task\TaskOrder;
use app\api\model\UserRecomLog;
use app\common\model\OrderCash;
use \app\common\model\User as UserModel;
use captcha\Captcha;
use captcha\Captcode;
use think\facade\Db;

/**
 * 会员接口.
 */
class User extends Api
{
    protected $noNeedLogin = ['login', 'mobilelogin', 'register', 'resetpwd', 'changemobile', 'wechat_login', 'wechat_mobile','getCaptcha', 'sendsms'];
    protected $noNeedRight = '*';

    public function _initialize()
    {
        parent::_initialize();
    }

    /**
     * 会员中心.
     */
    public function index()
    {
        $userinfo = $this->auth->getUserInfo();
        
//        $userinfo['is_sign'] = \app\api\model\UserSign::checkSign($this->auth->id);
//        $userinfo['today_money'] = \app\common\model\UserMoneyLog::where('user_id', $this->auth->id)->where('kind', 'in', ['wk', 'recom', 'sign'])->whereDay('create_time')->sum('money');

        $less_amount = 0;
        $nextLevel = \app\api\model\UserLevel::where('level', '>', $this->auth->level)->order('level asc')->find();
        if ($nextLevel) {
            $less_amount = bcsub($nextLevel->upgrade_money, $this->auth->money);
        }
        $tuanduinum = 0;

        $tuanduinum += UserRecomLog::where('user_pid', $this->auth->id)->count();
        $tuanduinum += UserRecomLog::where('user_ppid', $this->auth->id)->count();
        $tuanduinum += UserRecomLog::where('user_pppid', $this->auth->id)->count();
        
        
        $userinfo['cash_money'] = round($userinfo['cash_money']);
        $userinfo['money'] = number_format(round($userinfo['money']));
        $userinfo['topup_money'] = round($userinfo['topup_money']);
        $userinfo['valid_money'] = number_format(round($userinfo['valid_money']));
        $userinfo['yongjin'] = round($userinfo['yongjin']);
        $userinfo['zongyj'] = round($userinfo['zongyj']);
        $userinfo['recom_money'] = round($userinfo['recom_money']);
        $userinfo['less_amount'] = $less_amount;
        $userinfo['recom_nums'] = $tuanduinum;

        // 冻结金额 
        $orderdongjie = TaskOrder::where('user_id', $this->auth->id)->where('bao_status', 1)->where('status', 1)
            ->sum('dongjie');
        $orderdongjie += TaskOrder::where('user_id', $this->auth->id)->where('liandan_status', 1)->where('status', 2)
            ->sum('dongjie');
        
        
        // if($order){
        //     //判断是否使用订单中佣金比例
        //     if($order['yongjin_rate'] > 0){
        //         $yongjin_rate = $order['yongjin_rate'];
        //     }else{
        //         $level = Db::table('ea_user_level')->where('level',$this->auth->level)->find();
        //         $yongjin_rate = $level['earn_rate'];
        //     }
        //     $baonumberyongjin = $order['price']*$order['number']*($yongjin_rate/100);
        //     $baonumber = $order['price']*$order['number'] + $baonumberyongjin;
            
            
        // }
        
        $userinfo['freeze_money'] = number_format(round($orderdongjie));
        $userinfo['valid_money'] = OrderCash::where(['user_id'=>$this->auth->id,'status'=>'pass'])->sum('cash_price');
        $this->success('', ['userinfo' => $userinfo]);
    }
    
    public function sendsms()
    {
        $mobile = $this->request->param('mobile');
        if (! $mobile) {
            $this->error(__('Invalid parameters'));
        }
        $code = mt_rand(1000, 9999);
        
        $statusStr = array(
            "0" => "短信发送成功",
            "-1" => "参数不全",
            "-2" => "服务器空间不支持,请确认支持curl或者fsocket，联系您的空间商解决或者更换空间！",
            "30" => "密码错误",
            "40" => "账号不存在",
            "41" => "余额不足",
            "42" => "帐户已过期",
            "43" => "IP地址限制",
            "50" => "内容含有敏感词"
        );
        $smsapi = "http://api.smsbao.com/";
        $user = "andy666"; //短信平台帐号
        $pass = md5("xiaoliang123"); //短信平台密码
        $content="【Marvels】Your verification code is ".$code.". If it is not done by yourself, please ignore this message.";//要发送的短信内容
        $phone = urlencode('+'.$mobile);//要发送短信的手机号码
        $sendurl = $smsapi."wsms?u=".$user."&p=".$pass."&m=".$phone."&c=".urlencode($content);
        $result =file_get_contents($sendurl) ;
        
        if ($result == '0') {
            Cache::set('sms:' . $mobile, $code, 300);
            
            $this->success('Gửi thành công');
        } else {
            $this->error('Gửi thất bại');
        }
        
        //echo $statusStr[$result];
    }
    
    public function sendsmsss()
    {
        $mobile = $this->request->param('mobile');
        if (! $mobile) {
            $this->error(__('Invalid parameters'));
        }
        $code = mt_rand(1000, 9999);
        
        $appkey = 'dImWKLt1';
        $secretkey = 'OmIPMCYo';
        $phone = $mobile;
        $content = urlencode('Mã xác minh của bạn là:' . $code);
        $url = 'http://api.wftqm.com/api/sms/mtsend';
        $data = compact('appkey', 'secretkey', 'phone', 'content');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded')); // 设置Content-Type
        $output = curl_exec($ch);
        $res = json_decode($output, true);
        $res_code = $res['code'] ?? '';
        if ($res_code == '0') {
            Cache::set('sms:' . $phone, $code, 300);
            
            $this->success('Gửi thành công');
        } else {
            $this->error('Gửi thất bại');
        }
        
        
        // $appkey = 'JS28Ga';
        // $appcode = '1000';
        // $appsecret = 'YFtJ3c';
        // $uid = md5(uniqid(mt_rand(), true));
        // $phone = $mobile;
        // $msg = 'Mã xác minh của bạn là:' . $code;
        // $url = "http://190.92.213.148:9090/sms/batch/v2";

        // $data = compact('appkey', 'appcode', 'appsecret', 'uid', 'phone', 'msg');
        // $ch = curl_init();
        // curl_setopt($ch, CURLOPT_URL, $url);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        // curl_setopt($ch, CURLOPT_POST, 1);
        // curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        // $output = curl_exec($ch);
        // curl_close($ch);
    
        // $res = json_decode($output, true);
        // $res_code = $res['code'] ?? '';
        // if ($res_code == '00000') {
        //     Cache::set('sms:' . $phone, $code, 300);
            
        //     $this->success('Gửi thành công', ['code' =>$code]);
        // } else {
        //     $this->error('Gửi thất bại');
        // }
    }

    /**
     * 会员登录.
     *
     * @param string $account  账号
     * @param string $password 密码
     */
    public function login()
    {
        $account = $this->request->param('account');
        $area_code = $this->request->param('area_code');
        $mobile = $this->request->param('mobile');
        $password = $this->request->param('password');
        if (! $mobile || ! $password) {
            $this->error(__('Invalid parameters'));
        }
        $ret = $this->auth->login($mobile, $password);
        if ($ret) {
            $data = ['userinfo' => $this->auth->getUserinfo()];
            $this->success(__('Logged in successful'), $data);
        } else {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 手机验证码登录.
     *
     * @param string $mobile  手机号
     * @param string $captcha 验证码
     */
    public function mobilelogin()
    {
        $mobile = $this->request->param('mobile/d', '', 'trim,strip_tags,htmlspecialchars');
        $captcha = $this->request->param('captcha/s', '', 'trim,strip_tags,htmlspecialchars');
        $openid = $this->request->param('openid/s', '', 'trim,strip_tags,htmlspecialchars');
        $key = $this->request->param('key/s', '', 'trim,strip_tags,htmlspecialchars');
        if (! $mobile || ! $captcha) {
            $this->error(__('Invalid parameters'));
        }
        if (! Validate::regex($mobile, "^1\d{10}$")) {
            $this->error(__('Mobile is incorrect'));
        }
//        if (! Sms::check($mobile, $captcha, 'mobilelogin')) {
//            $this->error(__('Captcha is incorrect'));
//        }
        $this->checkCaptcha($key,$captcha);
        $user = UserModel::where('mobile',$mobile)->find();
        if ($user) {
            if ($user->status != 'normal') {
                $this->error(__('Account is locked'));
            }
            //如果已经有账号则直接登录
            $ret = $this->auth->direct($user->id);
        } else {
            $ret = $this->auth->register($mobile, Random::alnum(), '', $mobile, ['weixin_openid'=>$openid]);
        }
        if ($ret) {
//            Sms::flush($mobile, 'mobilelogin');
            $data = ['userinfo' => $this->auth->getUserinfo()];
            $this->success(__('Logged in successful'), $data);
        } else {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 注册会员.
     *
     * @param string $username 用户名
     * @param string $password 密码
     * @param string $email    邮箱
     * @param string $mobile   手机号
     * @param string $code   验证码
     */
    public function register()
    {
        $username = $this->request->param('username/s', '', 'trim,strip_tags,htmlspecialchars');
        $password = $this->request->param('password/s', '', 'trim,strip_tags,htmlspecialchars');
        $repassword = $this->request->param('repassword/s', '', 'trim,strip_tags,htmlspecialchars');
        $area_code = $this->request->param('area_code/s', '', 'trim,strip_tags,htmlspecialchars');
        $mobile = $this->request->param('mobile/s', '', 'trim,strip_tags,htmlspecialchars');
        // $captcha = $this->request->param('captcha/s', '', 'trim,strip_tags,htmlspecialchars');
        // $key = $this->request->param('key/s', '', 'trim,strip_tags,htmlspecialchars');
        $pay_password = $this->request->param('pay_password/s', '', 'trim,strip_tags,htmlspecialchars');
        $recomno = $this->request->param('recomno/s', '', 'trim,strip_tags,htmlspecialchars');
        $trc = $this->request->param('trc/s', '', 'trim,strip_tags,htmlspecialchars');
        $erc = $this->request->param('erc/s', '', 'trim,strip_tags,htmlspecialchars');
        
        $code = $this->request->param('code/s', '', 'trim,strip_tags,htmlspecialchars');
        // if (! $username || ! $password) {
        //     $this->error(__('Invalid parameters'));
        // }
        
        if (! $password) {
            $this->error(__('Invalid parameters'));
        }
        if (! $pay_password) {
            $this->error(__('Invalid parameters'));
        }
        if ($password != $repassword) {
            $this->error(__('Confirm password incorrect'));
        }
        if (!preg_match('/^(?![0-9]+$)(?![a-zA-Z]+$)[0-9A-Za-z]{6,20}$/', $password)) {
            $this->error(__('Password must be 6 to 20 characters'));
        }
        if (!$recomno) {
            $this->error(__('Vilid recomno'));
        }
        
        if (!$code) {
            $this->error('CAPTCHA bị lỗi');
        }

        //     if ($code != Cache::get('sms:' . $mobile) && $code != 123123) {
        //     $this->error('CAPTCHA bị lỗi');
        // }
//         if ($mobile && ! Validate::regex($mobile, "^1\d{10}$")) {
//             $this->error(__('Mobile is incorrect'));
//         }
        // if (sysconfig('site', 'register_code') == 1) {
        //     $ret = Sms::check($mobile, $captcha, 'register');
        //     if (!$ret) {
        //         $this->error(__('Captcha is incorrect'));
        //     }
        // }
        // 验证图形验证码
        // $this->checkCaptcha($key,$captcha);
        //  if (empty($mobile)) {
        //      $mobile = $username;
        //  }
        $username = $mobile;
        $ret = $this->auth->register($username, $password, null, $mobile, $area_code , ['pay_password'=>$pay_password]);
        if ($ret) {
            $data = ['userinfo' => $this->auth->getUserinfo()];
            $this->success(__('Sign up successful'), $data);
        } else {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 注销登录.
     */
    public function logout()
    {
        $this->auth->logout();
        $this->success(__('Logout successful'));
    }

    /**
     * 修改会员个人信息.
     *
     * @param string $avatar   头像地址
     * @param string $username 用户名
     * @param string $nickname 昵称
     * @param string $bio      个人简介
     */
    public function profile()
    {
        $user = $this->auth->getUser();
        // $username = $this->request->post('username');
        $nickname = $this->request->post('nickname', '', 'trim,strip_tags,htmlspecialchars');
        $avatar = $this->request->post('avatar', '', 'trim,strip_tags,htmlspecialchars');
        $bio = $this->request->post('bio', '', 'trim,strip_tags,htmlspecialchars');
        $gender = $this->request->post('gender/d');
        // if ($username) {
        //     $exists = UserModel::where('username', $username)->where('id', '<>', $this->auth->id)->find();
        //     if ($exists) {
        //         $this->error(__('Username already exists'));
        //     }
        //     $user->username = $username;
        // }
        if ($nickname) {
            $user->nickname = $nickname;
        }
        if ($avatar) {
            $user->avatar = $avatar;
        }
        if ($gender) {
            $user->gender = $gender;
        }
        if ($bio) {
            $user->bio = $bio;
        }
        if ($this->citycode) {
            $user->area = $this->citycode;
        }
        $user->save();

        $this->success();
    }

    /**
     * 修改邮箱.
     *
     * @param string $email   邮箱
     * @param string $captcha 验证码
     */
    public function changeemail()
    {
        $user = $this->auth->getUser();
        $email = $this->request->post('email');
        $captcha = $this->request->param('captcha');
        if (! $email || ! $captcha) {
            $this->error(__('Invalid parameters'));
        }
        if (! Validate::is($email, 'email')) {
            $this->error(__('Email is incorrect'));
        }
        if (UserModel::where('email', $email)->where('id', '<>', $user->id)->find()) {
            $this->error(__('Email already exists'));
        }
        $result = Ems::check($email, $captcha, 'changeemail');
        if (! $result) {
            $this->error(__('Captcha is incorrect'));
        }
        $verification = $user->verification;
        $verification->email = 1;
        $user->verification = $verification;
        $user->email = $email;
        $user->save();

        Ems::flush($email, 'changeemail');
        $this->success();
    }

    /**
     * 修改手机号.
     *
     * @param string $mobile   手机号
     * @param string $captcha 验证码
     */
    public function changemobile()
    {
        $user = $this->auth->getUser();
        $mobile = $this->request->param('mobile');
        $captcha = $this->request->param('captcha');
        if (! $mobile || ! $captcha) {
            $this->error(__('Invalid parameters'));
        }
        if (! Validate::regex($mobile, "^1\d{10}$")) {
            $this->error(__('Mobile is incorrect'));
        }
        if (UserModel::where('mobile', $mobile)->where('id', '<>', $user->id)->find()) {
            $this->error(__('Mobile already exists'));
        }
        $result = Sms::check($mobile, $captcha, 'changemobile');
        if (! $result) {
            $this->error(__('Captcha is incorrect'));
        }
        $verification = $user->verification;
        $verification->mobile = 1;
        $user->verification = $verification;
        $user->mobile = $mobile;
        $user->save();

        Sms::flush($mobile, 'changemobile');
        $this->success();
    }

    /**
     * 重置密码
     *
     * @param string $mobile      手机号
     * @param string $newpassword 新密码
     * @param string $captcha     验证码
     */
    public function resetpwd()
    {
        $type = $this->request->param('type/s', 'mobile');
        $mobile = $this->request->param('mobile');
        $email = $this->request->param('email');
        $newpassword = $this->request->param('newpassword');
        $captcha = $this->request->param('captcha');
        if (! $newpassword || ! $captcha) {
            $this->error(__('Invalid parameters'));
        }
        if ($type == 'mobile') {
            if (! Validate::regex($mobile, "^1\d{10}$")) {
                $this->error(__('Mobile is incorrect'));
            }
            $user = UserModel::where('mobile',$mobile)->find();
            if (! $user) {
                $this->error(__('User not found'));
            }
            $ret = Sms::check($mobile, $captcha, 'resetpwd');
            if (! $ret) {
                $this->error(__('Captcha is incorrect'));
            }
            Sms::flush($mobile, 'resetpwd');
        } else {
            if (! Validate::is($email, 'email')) {
                $this->error(__('Email is incorrect'));
            }
            $user = UserModel::where('email',$email)->find();
            if (! $user) {
                $this->error(__('User not found'));
            }
            $ret = Ems::check($email, $captcha, 'resetpwd');
            if (! $ret) {
                $this->error(__('Captcha is incorrect'));
            }
            Ems::flush($email, 'resetpwd');
        }
        //模拟一次登录
        $this->auth->direct($user->id);
        $ret = $this->auth->changepwd($newpassword, '', true);
        if ($ret) {
            $this->success(__('Reset password successful'));
        } else {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 修改密碼
     */
    public function editpwd()
    {
        $old_password = $this->request->param('old_password');
        $password = $this->request->param('password');
        $repassword = $this->request->param('repassword');

        if ($password != $repassword) {
            $this->error(__('Confirm password incorrect'));
        }

        $ret = $this->auth->changepwd($password, $old_password);
        if ($ret) {
            $this->success(__('Reset password successful'));
        } else {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 修改支付密碼
     */
    public function editpaypwd()
    {
        $old_password = $this->request->param('old_password');
        $password = $this->request->param('password');
        $repassword = $this->request->param('repassword');

        if ($password != $repassword) {
            $this->error(__('Confirm password incorrect'));
        }

        $ret = $this->auth->changepaypwd($password, $old_password);
        if ($ret) {
            $this->success(__('Reset password successful'));
        } else {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 邀请信息
     * @return void
     */
    public function recominfo()
    {
        $recomData = [
            'linkurl' => request()->domain().'/h5/#/pages/login/register?recomno='.$this->auth->recomno,
            'recomno' => $this->auth->recomno,

        ];
        $recomData['qrcode'] = request()->domain().'/qrcode/build?padding=5&text='.urlencode($recomData['linkurl']);
        $this->success('', $recomData);
    }

    /**
     * 邀请列表
     * @return [type] [description]
     */
    public function recom_list()
    {
        $user_pid = $this->request->param('user_pid/d');
        $list = UserModel::where('user_pid', $user_pid ?: $this->auth->id)->field('id,username,nickname,mobile,avatar,recom_nums,jointime')->order('id desc')->paginate(20);

        $this->success('', $list);
    }

    /**
     * 积分列表
     */
    public function score_log()
    {
        $store_id = $this->request->param('store_id/d');
        $card_id = $this->request->param('card_id/d');
        $list = \app\common\model\StoreUserScoreLog::where('user_id', $this->auth->id)->where('card_id', $card_id)->order('id desc')->paginate(10);

        $this->success('', $list);
    }

    /**
     * 实名认证
     */
    public function add_realauth()
    {
        $params['name'] = $this->request->param('name/s', '', 'trim,strip_tags,htmlspecialchars');
        $params['idcard'] = $this->request->param('idcard/s', '', 'trim,strip_tags,htmlspecialchars');
        $params['front_image'] = $this->request->param('front_image/s', '', 'trim,strip_tags,htmlspecialchars');
        $params['back_image'] = $this->request->param('back_image/s', '', 'trim,strip_tags,htmlspecialchars');
        if (!$params['name']) {
            $this->error(__('Name is incorrect'));
        }
        if (!$params['idcard']) {
            $this->error(__('Idcard is incorrect'));
        }
        if (!$params['front_image']) {
            $this->error(__('Front is incorrect'));
        }
        if (!$params['back_image']) {
            $this->error(__('Back is incorrect'));
        }

        $this->success('', (new \app\common\model\UserRealauth())->addRealauth($params));
    }

    /**
     * 实名认证-详情
     */
    public function realauth_detail()
    {

        $this->success('', (new \app\common\model\UserRealauth())->detail($this->auth->id));
    }

    /**
     * 获取图形验证码
     */
    public function getCaptcha()
    {
        $code = new captcode();
        $generator = $code->generate();
        //var_dump($generator);

        $capt = new captcha();
        $data = $capt->create($generator);

        Cache::set($generator['key'],$generator['value'],60);

        $this->success('',$data);
    }

    /**
     *  验证图形验证码
     */
    public function checkCaptcha($key = '',$captcha = ''){
        //比较
        $ccode = new captcode();
        $resCheck = $ccode->check($captcha,$key);
        if ($resCheck['code'] != 200) {
            $this->error(__('Verification code error'));
        }

        return true;

    }
}
