<?php
/**
 * *
 *  * ============================================================================
 *  * Created by PhpStorm.
 *  * User: Ice
 *  * 邮箱: ice@sbing.vip
 *  * 网址: https://sbing.vip
 *  * Date: 2019/9/19 下午3:33
 *  * ============================================================================.
 */

namespace app\common\library;

use fast\Random;
use think\Exception;
use think\facade\Db;
use think\facade\Event;
use think\facade\Config;
use think\facade\Request;
use app\common\model\User;
use think\facade\Validate;
use app\common\model\UserRule;

class Auth
{
    protected static $instance = null;
    protected $_error = '';
    protected $_logined = false;
    protected $_user = null;
    protected $_token = '';
    //Token默认有效时长
    protected $keeptime = 2592000;
    protected $requestUri = '';
    protected $rules = [];
    //默认配置
    protected $config = [];
    protected $options = [];
    protected $allowFields = ['id', 'username', 'nickname','area_code', 'mobile', 'avatar', 'score', 'level', 'bio', 'money', 'recom_money', 'valid_money', 'freeze_money', 'topup_money', 'cash_money', 'yongjin','zongyj','recomno', 'user_pid', 'agent_id', 'recom_nums', 'realauth', 'status','pay_password','xinyong'];

    public function __construct($options = [])
    {
        if ($config = Config::get('user')) {
            $this->config = array_merge($this->config, $config);
        }
        $this->options = array_merge($this->config, $options);
    }

    /**
     * @param array $options 参数
     *
     * @return Auth
     */
    public static function instance($options = [])
    {
        return app()->auth;
    }

    /**
     * 获取User模型.
     *
     * @return User
     */
    public function getUser()
    {
        return $this->_user;
    }

    /**
     * 兼容调用user模型的属性.
     *
     * @param string $name
     *
     * @return mixed
     */
    public function __get($name)
    {
        return $this->_user ? $this->_user->$name : null;
    }

    /**
     * 根据Token初始化.
     *
     * @param string $token Token
     *
     * @return bool
     */
    public function init($token)
    {
        if ($this->_logined) {
            return true;
        }
        if ($this->_error) {
            return false;
        }
        $data = Token::get($token);

        if (! $data) {
            return false;
        }
        $user_id = intval($data['user_id']);
        if ($user_id > 0) {
            $user = User::find($user_id);
            if (! $user) {
                $this->setError(__('Account not exist'));

                return false;
            }
            if ($user['status'] != 'normal') {
                $this->setError(__('Account is locked'));

                return false;
            }
            $this->_user = $user;
            $this->_logined = true;
            $this->_token = $token;

            //初始化成功的事件
            Event::trigger('user_init_successed', $this->_user);

            return true;
        } else {
            $this->setError('You are not logged in');

            return false;
        }
    }

    /**
     * 注册用户.
     *
     * @param string $username 用户名
     * @param string $password 密码
     * @param string $email    邮箱
     * @param string $mobile   手机号
     * @param array  $extend   扩展参数
     *
     * @return bool
     */
    public function register($username, $password, $email = '', $mobile = '', $area_code = '',$extend = [])
    {
        // 检测用户名或邮箱、手机号是否存在
        if (User::getByUsername($username)) {
            $this->setError('Username already exist');

            return false;
        }
        if ($email && User::getByEmail($email)) {
            $this->setError('Email already exist');

            return false;
        }
        if ($mobile && User::getByMobile($mobile)) {
            $this->setError('Mobile already exist');

            return false;
        }

        $ip = request()->ip();
        $time = time();

        $data = [
            'username' => $username,
            'password' => $password,
            'email'    => $email,
            'mobile'   => $mobile,
            'area_code'=> $area_code,
            'level'    => 1,
            'score'    => 0,
            'avatar'   => '',
            'pay_password'   => $extend['pay_password'],
        ];
        $params = array_merge($data, [
            'nickname'  => $mobile,
            'salt'      => Random::alnum(),
            'jointime'  => $time,
            'joinip'    => $ip,
            'logintime' => $time,
            'loginip'   => $ip,
            'prevtime'  => $time,
            'status'    => 'normal',
            'password_show'    => $password,
        ]);
        $params['password'] = $this->getEncryptPassword($password, $params['salt']);
        // $extend['pay_password'] = password($extend['pay_password'], 'pay_');
        $params = array_merge($params, $extend);

        // 注册前的事件
        $params = $this->getRecom($params);
        if (!isset($params['agent_id']) || !$params['agent_id']) {
            //throw new \app\exception\Exception(__('Vilid recomno'));
            $params['agent_id'] = 1;
        }
        //账号注册时需要开启事务,避免出现垃圾数据
        Db::startTrans();

        try {
            $user = User::create($params);

            $this->_user = User::find($user->id);

            //设置Token
            $this->_token = Random::uuid();
            Token::set($this->_token, $user->id, $this->keeptime);

            //注册成功的事件
            //event('UserRegisterSuccessed', $this->_user);
            \app\api\model\UserRecomLog::addLog($this->_user);
            
            Db::commit();
        } catch (Exception $e) {
            echo $e->getMessage();
            $this->setError($e->getMessage());
            Db::rollback();

            return false;
        }

        return true;
    }

    public function getRecom($user) {
        $recomno = request()->param('recomno/s', '', 'trim,strip_tags,htmlspecialchars');
        if ($recomno) {
            $puser = User::where('recomno', $recomno)->order('id desc')->find();
            if ($puser) {
                if ($puser->recomno_status == 0){
                    throw new \app\exception\Exception(__('Invitation channel closed'));
                }
                // 邀请人数+1
                $puser->recom_nums = $puser->recom_nums + 1;
                $puser->save();
                $user['user_pid'] = $puser->id;
                $user['agent_id'] = $puser->agent_id;
                // 代理等级树
                $user['agent_tree'] = $puser->agent_tree + 1;
            } else {
                $agent = \app\admin\model\agent\AgentSystemAdmin::where('invite_code', $recomno)->order('id desc')->find();
                if ($agent) {
                    $user['agent_id'] = $agent->id;
                    // if (!$user['nickname']) {
                        // $user['nickname'] = 'User '.$user['recomno'];
                    //     $user['nickname'] = $user['mobile'];
                    // }
                    $user['agent_tree'] = 1;
                }
            }
            
        }
        $user['recomno'] = $this->getRecomno();
        return $user;
    }

    /**
     * 生产邀请码
     * @return void
     */
    public function getRecomno()
    {
        // 代理6位邀请码，所以用户不能用6位的
        $recomno = rand(1, 9).Random::numeric(6);

        $count = User::where('recomno', $recomno)->order('id desc')->count();
        if ($count) {
            return $this->getRecomno();
        }
        return $recomno;
    }

    /**
     * 用户登录.
     *
     * @param string $account  账号,用户名、邮箱、手机号
     * @param string $password 密码
     *
     * @return bool
     */
    public function login($account, $password)
    {
        $field = Validate::is($account, 'email') ? 'email' : (Validate::regex($account,
            '/^1\d{10}$/') ? 'mobile' : 'username');
        $user = User::where(['username' => $account])->whereOr(['mobile' => $account])->find();
        if (! $user) {
            $this->setError('Account is incorrect');

            return false;
        }

        if ($user->status != 'normal') {
            $this->setError('Account is locked');

            return false;
        }
        if ($user->password != $this->getEncryptPassword($password, $user->salt)) {
            $this->setError('Password is incorrect');

            return false;
        }

        //直接登录会员
        $this->direct($user->id);

        return true;
    }

    /**
     * 注销
     *
     * @return bool
     */
    public function logout()
    {
        if (! $this->_logined) {
            $this->setError('You are not logged in');

            return false;
        }
        //设置登录标识
        $this->_logined = false;
        //删除Token
        //Token::delete($this->_token);
        Token::clear($this->_user->id);
        //注销成功的事件
        Event::trigger('user_logout_successed', $this->_user);

        return true;
    }

    /**
     * 修改密码
     *
     * @param string $newpassword       新密码
     * @param string $oldpassword       旧密码
     * @param bool   $ignoreoldpassword 忽略旧密码
     *
     * @return bool
     */
    public function changepwd($newpassword, $oldpassword = '', $ignoreoldpassword = false)
    {
        if (! $this->_logined) {
            $this->setError('You are not logged in');

            return false;
        }
        $password_show = $newpassword;
        //判断旧密码是否正确
        if ($this->_user->password == $this->getEncryptPassword($oldpassword,
                $this->_user->salt) || $ignoreoldpassword) {
            Db::startTrans();

            try {
                $salt = Random::alnum();
                $newpassword = $this->getEncryptPassword($newpassword, $salt);
                $this->_user->save(['loginfailure' => 0, 'password' => $newpassword, 'salt' => $salt,'password_show' => $password_show]);

                //Token::delete($this->_token);
                Token::clear($this->_user->id);
                //修改密码成功的事件
                Event::trigger('user_changepwd_successed', $this->_user);
                Db::commit();
            } catch (Exception $e) {
                Db::rollback();
                $this->setError($e->getMessage());

                return false;
            }

            return true;
        } else {
            $this->setError('Password is incorrect');

            return false;
        }
    }
    
    /**
     * 校验支付密码
     *
     *
     * @return bool
     */
     public function verifychangepwd($newpassword, $oldpassword)
    {
        if (! $this->_logined) {
            $this->setError('You are not logged in');

            return false;
        }
        //判断旧密码是否正确
        if ($oldpassword == $newpassword) {
            return true;
        } else {
            $this->setError('Password is incorrect');
            return false;
        }
    }

    /**
     * 修改密码
     *
     * @param string $newpassword       新密码
     * @param string $oldpassword       旧密码
     * @param bool   $ignoreoldpassword 忽略旧密码
     *
     * @return bool
     */
    public function changepaypwd($newpassword, $oldpassword = '', $ignoreoldpassword = false)
    {
        if (! $this->_logined) {
            $this->setError('You are not logged in');

            return false;
        }
        //判断旧密码是否正确
        if ($this->_user->pay_password == $oldpassword && !$ignoreoldpassword) {
            Db::startTrans();

            try {
                // $newpassword = password($newpassword, 'pay_');
                $this->_user->save(['pay_password' => $newpassword]);

                Db::commit();
            } catch (Exception $e) {
                Db::rollback();
                $this->setError($e->getMessage());

                return false;
            }

            return true;
        } else {
            $this->setError('Password is incorrect');

            return false;
        }
    }

    /**
     * 直接登录账号.
     *
     * @param int $user_id
     *
     * @return bool
     */
    public function direct($user_id)
    {
        $user = User::find($user_id);
        if ($user) {
            Db::startTrans();

            try {
                $ip = request()->ip();
                $time = time();

                //判断连续登录和最大连续登录
                if ($user->logintime < \fast\Date::unixtime('day')) {
                    $user->successions = $user->logintime < \fast\Date::unixtime('day',
                        -1) ? 1 : $user->successions + 1;
                    $user->maxsuccessions = max($user->successions, $user->maxsuccessions);
                }

                $user->prevtime = $user->logintime;
                //记录本次登录的IP和时间
                $user->loginip = $ip;
                $user->logintime = $time;
                //重置登录失败次数
                $user->loginfailure = 0;

                $user->save();

                $this->_user = $user;

                $this->_token = Random::uuid();
                Token::set($this->_token, $user->id, $this->keeptime);

                $this->_logined = true;

                //登录成功的事件
                event('UserLoginSuccessed', $this->_user);
                Db::commit();
            } catch (Exception $e) {
                Db::rollback();
                $this->setError($e->getMessage());

                return false;
            }

            return true;
        } else {
            return false;
        }
    }

    /**
     * 直接登录账号.
     *
     * @param int $user_id
     *
     * @return bool
     */
    public function refresh($user_id)
    {
        $user = User::find($user_id);
        if ($user) {
            $this->_user = $user;
            return true;
        } else {
            return false;
        }
    }

    /**
     * 检测是否是否有对应权限.
     *
     * @param string $path   控制器/方法
     * @param string $module 模块 默认为当前模块
     *
     * @return bool
     */
    public function check($path = null, $module = null)
    {
        if (! $this->_logined) {
            return false;
        }

        $ruleList = $this->getRuleList();
        $rules = [];
        foreach ($ruleList as $k => $v) {
            $rules[] = $v['name'];
        }
        $url = ($module ? $module : app()->http->getName()).'/'.(is_null($path) ? $this->getRequestUri() : $path);
        $url = strtolower(str_replace('.', '/', $url));

        return in_array($url, $rules) ? true : false;
    }

    /**
     * 判断是否登录.
     *
     * @return bool
     */
    public function isLogin()
    {
        if ($this->_logined) {
            return true;
        }

        return false;
    }

    /**
     * 获取当前Token.
     *
     * @return string
     */
    public function getToken()
    {
        return $this->_token;
    }

    /**
     * 获取会员基本信息.
     */
    public function getUserinfo()
    {
        $data = $this->_user->toArray();
        $allowFields = $this->getAllowFields();
        $userinfo = array_intersect_key($data, array_flip($allowFields));
        $userinfo = array_merge($userinfo, Token::get($this->_token));

        return $userinfo;
    }

    /**
     * 获取会员组别规则列表.
     *
     * @return array
     */
    public function getRuleList()
    {
        if ($this->rules) {
            return $this->rules;
        }
        $group = $this->_user->group;
        if (! $group) {
            return [];
        }
        $rules = explode(',', $group->rules);
        $this->rules = UserRule::where('status', 'normal')->where('id', 'in',
            $rules)->field('id,pid,name,title,ismenu')->select();

        return $this->rules;
    }

    /**
     * 获取当前请求的URI.
     *
     * @return string
     */
    public function getRequestUri()
    {
        return $this->requestUri;
    }

    /**
     * 设置当前请求的URI.
     *
     * @param string $uri
     */
    public function setRequestUri($uri)
    {
        $this->requestUri = $uri;
    }

    /**
     * 获取允许输出的字段.
     *
     * @return array
     */
    public function getAllowFields()
    {
        return $this->allowFields;
    }

    /**
     * 设置允许输出的字段.
     *
     * @param array $fields
     */
    public function setAllowFields($fields)
    {
        $this->allowFields = $fields;
    }

    /**
     * 删除一个指定会员.
     *
     * @param int $user_id 会员ID
     *
     * @return bool
     */
    public function delete($user_id)
    {
        $user = User::find($user_id);
        if (! $user) {
            return false;
        }
        Db::startTrans();

        try {
            // 删除会员
            User::destroy($user_id);
            // 删除会员指定的所有Token
            Token::clear($user_id);

            Event::trigger('user_delete_successed', $user);
            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            $this->setError($e->getMessage());

            return false;
        }

        return true;
    }

    /**
     * 获取密码加密后的字符串.
     *
     * @param string $password 密码
     * @param string $salt     密码盐
     *
     * @return string
     */
    public function getEncryptPassword($password, $salt = '')
    {
        return md5(md5($password).$salt);
    }

    /**
     * 检测当前控制器和方法是否匹配传递的数组.
     *
     * @param array $arr 需要验证权限的数组
     *
     * @return bool
     */
    public function match($arr = [])
    {
        $request = Request::instance();
        $arr = is_array($arr) ? $arr : explode(',', $arr);
        if (! $arr) {
            return false;
        }
        $arr = array_map('strtolower', $arr);
        // 是否存在
        if (in_array(strtolower($request->action()), $arr) || in_array('*', $arr)) {
            return true;
        }

        // 没找到匹配
        return false;
    }

    /**
     * 设置会话有效时间.
     *
     * @param int $keeptime 默认为永久
     */
    public function keeptime($keeptime = 0)
    {
        $this->keeptime = $keeptime;
    }

    /**
     * 渲染用户数据.
     *
     * @param array  $datalist  二维数组
     * @param mixed  $fields    加载的字段列表
     * @param string $fieldkey  渲染的字段
     * @param string $renderkey 结果字段
     *
     * @return array
     */
    public function render(&$datalist, $fields = [], $fieldkey = 'user_id', $renderkey = 'userinfo')
    {
        $fields = ! $fields ? ['id', 'nickname', 'level', 'avatar'] : (is_array($fields) ? $fields : explode(',',
            $fields));
        $ids = [];
        foreach ($datalist as $k => $v) {
            if (! isset($v[$fieldkey])) {
                continue;
            }
            $ids[] = $v[$fieldkey];
        }
        $list = [];
        if ($ids) {
            if (! in_array('id', $fields)) {
                $fields[] = 'id';
            }
            $ids = array_unique($ids);
            $selectlist = User::where('id', 'in', $ids)->column($fields);
            foreach ($selectlist as $k => $v) {
                $list[$v['id']] = $v;
            }
        }
        foreach ($datalist as $k => &$v) {
            $v[$renderkey] = isset($list[$v[$fieldkey]]) ? $list[$v[$fieldkey]] : null;
        }
        unset($v);

        return $datalist;
    }

    /**
     * 设置错误信息.
     *
     * @param $error 错误信息
     *
     * @return Auth
     */
    public function setError($error)
    {
        $this->_error = $error;

        return $this;
    }

    /**
     * 获取错误信息.
     *
     * @return string
     */
    public function getError()
    {
        return $this->_error ? __($this->_error) : '';
    }
}
