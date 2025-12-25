<?php
/**
 * *
 *  * ============================================================================
 *  * Created by PhpStorm.
 *  * User: Ice
 *  * 邮箱: ice@sbing.vip
 *  * 网址: https://sbing.vip
 *  * Date: 2019/9/19 下午3:21
 *  * ============================================================================.
 */

namespace app\common\controller;

use think\App;
use think\facade\Cache;
use think\Validate;
use think\Request;
use think\Response;
use think\facade\Lang;
use think\facade\Event;
use think\facade\Config;
use app\common\library\Auth;
use think\exception\ValidateException;
use think\exception\HttpResponseException;

/**
 * API控制器基类.
 */
class Api
{
    /**
     * @var Request Request 实例
     */
    protected $request;

    /**
     * @var bool 验证失败是否抛出异常
     */
    protected $failException = false;

    /**
     * @var bool 是否批量验证
     */
    protected $batchValidate = false;

    /**
     * @var array 前置操作方法列表
     */
    protected $beforeActionList = [];

    /**
     * 无需登录的方法,同时也就不需要鉴权了.
     *
     * @var array
     */
    protected $noNeedLogin = [];

    /**
     * 无需鉴权的方法,但需要登录.
     *
     * @var array
     */
    protected $noNeedRight = [];

    /**
     * 权限Auth.
     *
     * @var Auth
     */
    protected $auth = null;

    /**
     * 默认响应输出类型,支持json/xml.
     *
     * @var string
     */
    protected $responseType = 'json';

    /**
     * 经度
     *
     * @var string
     */
    protected $lng = '';

    /**
     * 纬度
     *
     * @var string
     */
    protected $lat = '';

    /**
     * 城市编码
     *
     * @var string
     */
    protected $citycode = '';

    /**
     * 构造方法.
     *
     * @param Request $request Request 对象
     */
    public function __construct(App $app)
    {
        $this->request = is_null($app->request) ? \think\facade\Request::instance() : $app->request;
        // 控制器初始化
        $this->_initialize();

        // 前置操作方法
        if ($this->beforeActionList) {
            foreach ($this->beforeActionList as $method => $options) {
                is_numeric($method) ?
                    $this->beforeAction($options) :
                    $this->beforeAction($method, $options);
            }
        }
    }

    /**
     * 初始化操作.
     */
    protected function _initialize()
    {
        if (Config::get('fastadmin.api_cross')) {
            //是否开启跨域
            if (isset($_SERVER['HTTP_ORIGIN'])) {
                header('Access-Control-Allow-Origin: '.$this->request->server('HTTP_ORIGIN'));
                header('Access-Control-Allow-Credentials: true');
                header('Access-Control-Max-Age: 86400');
            }
            if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
                if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD'])) {
                    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
                }
                if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS'])) {
                    header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
                }
                exit();
            }

        }

        $blackIps = Cache::get('blackIps', []);
        if ($blackIps && in_array(request()->ip(), $blackIps)) {
            $this->error(__('The request failed'));
        }
//        addNotifyLog('apirequest', date('Y-m-d H:i:s').' '.request()->ip().' '.$this->request->controller(). '/'.$this->request->action() .json_encode($this->request->param()));
        $paramsStr = strtolower(json_encode($this->request->param()));
        if (strpos($paramsStr, 'cat ') !== false || strpos($paramsStr, 'select') !== false || strpos($paramsStr, 'update') !== false || strpos($paramsStr, 'insert') !== false || strpos($paramsStr, 'delete') !== false || strpos($paramsStr, 'curl') !== false || strpos($paramsStr, 'passwd') !== false || strpos($paramsStr, './') !== false || substr_count($paramsStr, '%') > 3) {
            $this->error(__('The request failed'));
        }

        //移除HTML标签
        $this->request->filter('trim,strip_tags,htmlspecialchars');

        $this->auth = app()->auth;

        $modulename = app()->http->getName();
        $controllername = strtolower($this->request->controller());
        $actionname = strtolower($this->request->action());

        // 设置语言包
        $lang = $this->request->header('lang');
        $lang = config('lang.accept_language')[$lang] ?? 'vn-vn';
//        print_r($lang);exit();
        if ($lang && $lang != Lang::getLangSet() && in_array($lang, config('lang.allow_lang_list'))) {
            Lang::setLangSet($lang);
            cookie(config('lang.cookie_var'), $lang);
        }

        // token
        $token = $this->request->server('HTTP_TOKEN', $this->request->request('token', \think\facade\Cookie::get('token')));
        $this->lng = $this->request->header('LNG', $this->request->param('lng/f', \think\facade\Cookie::get('lng')));
        $this->lat = $this->request->header('LAT', $this->request->param('lat/f', \think\facade\Cookie::get('lat')));
        $this->citycode = $this->request->header('CITYCODE', $this->request->param('citycode/d', \think\facade\Cookie::get('citycode')));

        if ($this->lng && $this->lat) {
            \think\facade\Cookie::set('lng', $this->lng);
            \think\facade\Cookie::set('lat', $this->lat);
        }
        if ($this->citycode) {
            \think\facade\Cookie::set('citycode', $this->citycode);
        }

        $path = str_replace('.', '/', $controllername).'/'.$actionname;
        // 设置当前请求的URI
        $this->auth->setRequestUri($path);
        // 检测是否需要验证登录
        if (! $this->auth->match($this->noNeedLogin)) {

            //初始化
            $this->auth->init($token);
            //检测是否登录
            if (! $this->auth->isLogin()) {
                $this->error(__('Please login first'), null, 401);
            }
            // 判断是否需要验证权限
            if (! $this->auth->match($this->noNeedRight)) {
                // 判断控制器和方法判断是否有对应权限
                if (! $this->auth->check($path)) {
                    $this->error(__('You have no permission'), null, 403);
                }
            }
        } else {
            // 如果有传递token才验证是否登录状态
            if ($token) {
                $this->auth->init($token);
            }
        }
        $share_id = $this->request->header('SHAREID', $this->request->param('share_id/d'));
        if ($this->citycode && $share_id) {
            if ($this->auth->isLogin() && $this->auth->id != $share_id) { // && !$this->auth->marketer_id
                \app\common\model\UserMarketer::updateRelation($this->auth->id, $share_id, $this->citycode);
            }
        }

        // 加载当前控制器语言包
        $this->loadlang($controllername);

    }

    /**
     * 加载语言文件.
     *
     * @param string $name
     */
    protected function loadlang($name)
    {
        Lang::load(app()->getAppPath().'/lang/'.Lang::getLangset().'/'.str_replace('.', '/',
                strtolower($name)).'.php');
    }

    /**
     * 操作成功返回的数据.
     *
     * @param string $msg    提示信息
     * @param mixed  $data   要返回的数据
     * @param int    $code   错误码，默认为1
     * @param string $type   输出类型
     * @param array  $header 发送的 Header 信息
     */
    protected function success($msg = '', $data = null, $code = 1, $type = null, array $header = [])
    {
        $this->result($msg, $data, $code, $type, $header);
    }

    /**
     * 操作失败返回的数据.
     *
     * @param string $msg    提示信息
     * @param mixed  $data   要返回的数据
     * @param int    $code   错误码，默认为0
     * @param string $type   输出类型
     * @param array  $header 发送的 Header 信息
     */
    protected function error($msg = '', $data = null, $code = 0, $type = null, array $header = [])
    {
        $this->result($msg, $data, $code, $type, $header);
    }

    /**
     * 返回封装后的 API 数据到客户端.
     *
     * @param mixed  $msg    提示信息
     * @param mixed  $data   要返回的数据
     * @param int    $code   错误码，默认为0
     * @param string $type   输出类型，支持json/xml/jsonp
     * @param array  $header 发送的 Header 信息
     *
     * @throws HttpResponseException
     * @return void
     */
    protected function result($msg, $data = null, $code = 0, $type = null, array $header = [])
    {
        $result = [
            'code' => $code,
            'msg'  => $msg,
            'time' => time(),
            'data' => $data,
        ];
        // 如果未设置类型则自动判断
        $type = $type ? $type : ($this->request->param(config('var_jsonp_handler')) ? 'jsonp' : $this->responseType);

        if (isset($header['statuscode'])) {
            $code = $header['statuscode'];
            unset($header['statuscode']);
        } else {
            //未设置状态码,根据code值判断
            $code = $code >= 1000 || $code < 200 ? 200 : $code;
        }

        $response = Response::create($result, $type, $code)->header($header);
        // print_r($response);exit;
        throw new HttpResponseException($response);
    }

    /**
     * 前置操作.
     *
     * @param string $method  前置操作方法名
     * @param array  $options 调用参数 ['only'=>[...]] 或者 ['except'=>[...]]
     *
     * @return void
     */
    protected function beforeAction($method, $options = [])
    {
        if (isset($options['only'])) {
            if (is_string($options['only'])) {
                $options['only'] = explode(',', $options['only']);
            }

            if (! in_array($this->request->action(), $options['only'])) {
                return;
            }
        } elseif (isset($options['except'])) {
            if (is_string($options['except'])) {
                $options['except'] = explode(',', $options['except']);
            }

            if (in_array($this->request->action(), $options['except'])) {
                return;
            }
        }

        call_user_func([$this, $method]);
    }

    /**
     * 设置验证失败后是否抛出异常.
     *
     * @param bool $fail 是否抛出异常
     *
     * @return $this
     */
    protected function validateFailException($fail = true)
    {
        $this->failException = $fail;

        return $this;
    }

    /**
     * 验证数据.
     *
     * @param array        $data     数据
     * @param string|array $validate 验证器名或者验证规则数组
     * @param array        $message  提示信息
     * @param bool         $batch    是否批量验证
     *
     * @throws ValidateException
     *
     * @return array|string|true
     */
    protected function validate(array $data, $validate, array $message = [], bool $batch = false)
    {
        if (is_array($validate)) {
            $v = new Validate();
            $v->rule($validate);
        } else {
            if (strpos($validate, '.')) {
                // 支持场景
                [$validate, $scene] = explode('.', $validate);
            }
            $class = false !== strpos($validate, '\\') ? $validate : $this->app->parseClass('validate', $validate);
            $v = new $class();
            if (! empty($scene)) {
                $v->scene($scene);
            }
        }

        $v->message($message);

        // 是否批量验证
        if ($batch || $this->batchValidate) {
            $v->batch(true);
        }

        return $v->failException(true)->check($data);
    }
}
