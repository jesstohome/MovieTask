<?php
// 应用公共文件

use app\common\service\AuthService;
use app\common\service\AgentAuthService;
use think\Model;
use think\facade\Lang;
use think\facade\Event;
use think\facade\Config;
use think\facade\Cache;
use think\facade\Request;

if (!function_exists('__url')) {

    /**
     * 构建URL地址
     * @param string $url
     * @param array $vars
     * @param bool $suffix
     * @param bool $domain
     * @return string
     */
    function __url(string $url = '', array $vars = [], $suffix = true, $domain = false)
    {
        return url($url, $vars, $suffix, $domain)->build();
    }
}

if (!function_exists('password')) {

    /**
     * 密码加密算法
     * @param $value 需要加密的值
     * @param $type  加密类型，默认为md5 （md5, hash）
     * @return mixed
     */
    function password($value, $prefix='blog_')
    {
        $value = sha1($prefix) . md5($value) . md5('_encrypt') . sha1($value);
        return sha1($value);
    }

}

if (!function_exists('agent_password')) {

    /**
     * 密码加密算法
     * @param $value 需要加密的值
     * @param $type  加密类型，默认为md5 （md5, hash）
     * @return mixed
     */
    function agent_password($value)
    {
        $value = sha1('agent_') . md5($value) . md5('_agent_encrypt') . sha1($value);
        return sha1($value);
    }

}

if (!function_exists('xdebug')) {

    /**
     * debug调试
     * @param string|array $data 打印信息
     * @param string $type 类型
     * @param string $suffix 文件后缀名
     * @param bool $force
     * @param null $file
     */
    function xdebug($data, $type = 'xdebug', $suffix = null, $force = false, $file = null)
    {
        !is_dir(runtime_path() . 'xdebug/') && mkdir(runtime_path() . 'xdebug/');
        if (is_null($file)) {
            $file = is_null($suffix) ? runtime_path() . 'xdebug/' . date('Ymd') . '.txt' : runtime_path() . 'xdebug/' . date('Ymd') . "_{$suffix}" . '.txt';
        }
        file_put_contents($file, "[" . date('Y-m-d H:i:s') . "] " . "========================= {$type} ===========================" . PHP_EOL, FILE_APPEND);
        $str = (is_string($data) ? $data : ((is_array($data) || is_object($data)) ? print_r($data, true) : var_export($data, true))) . PHP_EOL;
        $force ? file_put_contents($file, $str) : file_put_contents($file, $str, FILE_APPEND);
    }
}

if (!function_exists('sysconfig')) {

    /**
     * 获取系统配置信息
     * @param $group
     * @param null $name
     * @return array|mixed
     */
    function sysconfig($group, $name = null)
    {
        $where = ['group' => $group];
        $value = empty($name) ? Cache::get("sysconfig_{$group}") : Cache::get("sysconfig_{$group}_{$name}");
        if (empty($value)) {
            if (!empty($name)) {
                $where['name'] = $name;
                $value = \app\admin\model\SystemConfig::where($where)->value('value');
                Cache::tag('sysconfig')->set("sysconfig_{$group}_{$name}", $value, 3600);
            } else {
                $value = \app\admin\model\SystemConfig::where($where)->column('value', 'name');
                Cache::tag('sysconfig')->set("sysconfig_{$group}", $value, 3600);
            }
        }
        return $value;
    }
}

if (!function_exists('array_format_key')) {

    /**
     * 二位数组重新组合数据
     * @param $array
     * @param $key
     * @return array
     */
    function array_format_key($array, $key)
    {
        $newArray = [];
        foreach ($array as $vo) {
            $newArray[$vo[$key]] = $vo;
        }
        return $newArray;
    }

}

if (!function_exists('auth')) {

    /**
     * auth权限验证
     * @param $node
     * @return bool
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    function auth($node = null)
    {
        if (app()->http->getName() == 'agent') {
            $authService = new AgentAuthService(session('agent.id'));
        } else {
            $authService = new AuthService(session('admin.id'));
        }
        $check = $authService->checkNode($node);
        return $check;
    }

}
if (!function_exists('uuid')) {
    /**
     * 获取全球唯一标识
     * @return string
     */
    function uuid()
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }
}
if (!function_exists('cutstr')) {
    /**
     * 截取字符串长度、HTML
     */
    function cutstr($string, $length, $dot = ' ...') {
        if(strlen($string) <= $length) {
            return $string;
        }

        $pre = chr(1);
        $end = chr(1);
        $string = str_replace(array('&', '"', '<', '>'), array($pre.'&'.$end, $pre.'"'.$end, $pre.'<'.$end, $pre.'>'.$end), $string);

        $strcut = '';
        $n = $tn = $noc = 0;
        while($n < strlen($string)) {
            $t = ord($string[$n]);
            if($t == 9 || $t == 10 || (32 <= $t && $t <= 126)) {
                $tn = 1; $n++; $noc++;
            } elseif(194 <= $t && $t <= 223) {
                $tn = 2; $n += 2; $noc += 2;
            } elseif(224 <= $t && $t <= 239) {
                $tn = 3; $n += 3; $noc += 2;
            } elseif(240 <= $t && $t <= 247) {
                $tn = 4; $n += 4; $noc += 2;
            } elseif(248 <= $t && $t <= 251) {
                $tn = 5; $n += 5; $noc += 2;
            } elseif($t == 252 || $t == 253) {
                $tn = 6; $n += 6; $noc += 2;
            } else {
                $n++;
            }

            if($noc >= $length) {
                break;
            }
        }
        if($noc > $length) {
            $n -= $tn;
        }

        $strcut = substr($string, 0, $n);

        $strcut = str_replace(array($pre.'&'.$end, $pre.'"'.$end, $pre.'<'.$end, $pre.'>'.$end), array('&', '"', '<', '>'), $strcut);

        $pos = strrpos($strcut, chr(1));
        if($pos !== false) {
            $strcut = substr($strcut,0,$pos);
        }
        return $strcut.$dot;
    }
}

/**
 * 获得插件内的服务类.
 *
 * @return array
 */
function get_addon_service()
{
    $addons = get_addon_list();
    $list = [];
    foreach ($addons as $name => $addon) {
        if (! $addon['state']) {
            continue;
        }
        $addonServiceDir = ADDON_PATH.$name.DIRECTORY_SEPARATOR.'service'.DIRECTORY_SEPARATOR;

        if (! is_dir($addonServiceDir)) {
            continue;
        }

        $service_files = is_dir($addonServiceDir) ? scandir($addonServiceDir) : [];
        $namespace = 'addons\\'.$name.'\\service\\';
        foreach ($service_files as $file) {
            if (strpos($file, '.php')) {
                $className = str_replace('.php', '', $file);
                $class = $namespace.$className;
                if (class_exists($class)) {
                    $list[] = $class;
                }

            }
        }
    }

    return $list;
}

/**
 * 获得插件自动加载的配置.
 *
 * @param  bool  $truncate  是否清除手动配置的钩子
 *
 * @return array
 */
function get_addon_autoload_config($truncate = false)
{
    // 读取addons的配置
    $config = (array) Config::get('addons');
    if ($truncate) {
        // 清空手动配置的钩子
        $config['hooks'] = [];
    }
    $route = [];
    // 读取插件目录及钩子列表
    $base = get_class_methods('\\think\\Addons');
    $base = array_merge($base, ['install', 'uninstall', 'enable', 'disable']);
    $url_domain_deploy = false;
    $addons = get_addon_list();
    $domain = [];
    foreach ($addons as $name => $addon) {
        if (! $addon['state']) {
            continue;
        }

        // 读取出所有公共方法
        $methods = (array) get_class_methods('\\addons\\'.$name.'\\'.ucfirst($name));
        // 跟插件基类方法做比对，得到差异结果
        $hooks = array_diff($methods, $base);
        // 循环将钩子方法写入配置中
        foreach ($hooks as $hook) {
            $hook = parseName($hook, 0, false);
            if (! isset($config['hooks'][$hook])) {
                $config['hooks'][$hook] = [];
            }
            // 兼容手动配置项
            if (is_string($config['hooks'][$hook])) {
                $config['hooks'][$hook] = explode(',', $config['hooks'][$hook]);
            }
            if (! in_array($name, $config['hooks'][$hook])) {
                $config['hooks'][$hook][] = $name;
            }
        }
        $conf = get_addon_config($addon['name']);
        if ($conf) {
            $conf['rewrite'] = isset($conf['rewrite']) && is_array($conf['rewrite']) ? $conf['rewrite'] : [];
            $rule = array_map(function ($value) use ($addon) {
                return "{$addon['name']}/{$value}";
            }, array_flip($conf['rewrite']));
            if (isset($conf['domain']) && $conf['domain']) {
                $domain[] = [
                    'addon'  => $addon['name'],
                    'domain' => $conf['domain'],
                    'rule'   => $rule,
                ];
            } else {
                $route = array_merge($route, $rule);
            }
        }
    }
    $config['service'] = get_addon_service();
    $config['route'] = $route;
    $config['route'] = array_merge($config['route'], $domain);

    return $config;
}

/**
 * 获取插件类的类名.
 *
 * @param  string  $name  插件名
 * @param  string  $type  返回命名空间类型
 * @param  string  $class  当前类名
 *
 * @return string
 */
function get_addon_class($name, $type = 'hook', $class = null)
{
    $name = parseName($name);
    // 处理多级控制器情况
    if (! is_null($class) && strpos($class, '.')) {
        $class = explode('.', $class);

        $class[count($class) - 1] = parseName(end($class), 1);
        $class = implode('\\', $class);
    } else {
        $class = parseName(is_null($class) ? $name : $class, 1);
    }
    switch ($type) {
        case 'controller':
            $namespace = '\\addons\\'.$name.'\\controller\\'.$class;
            break;
        default:
            $namespace = '\\addons\\'.$name.'\\'.$class;
    }

    return class_exists($namespace) ? $namespace : '';
}

/**
 * 读取插件的基础信息.
 *
 * @param  string  $name  插件名
 *
 * @return array
 */
function get_addon_info($name)
{
    $addon = get_addon_instance($name);
    if (! $addon) {
        return [];
    }

    return $addon->getInfo($name);
}

/**
 * 获取插件类的配置数组.
 *
 * @param  string  $name  插件名
 *
 * @return array
 */
function get_addon_fullconfig($name)
{
    $addon = get_addon_instance($name);
    if (! $addon) {
        return [];
    }

    return $addon->getFullConfig($name);
}

/**
 * 获取插件类的配置值值
 *
 * @param  string  $name  插件名
 *
 * @return array
 */
function get_addon_config($name)
{
    $addon = get_addon_instance($name);
    if (! $addon) {
        return [];
    }

    return $addon->getConfig($name);
}

/**
 * 获取插件的单例.
 *
 * @param  string  $name  插件名
 *
 * @return mixed|null
 */
function get_addon_instance($name)
{
    static $_addons = [];
    if (isset($_addons[$name])) {
        return $_addons[$name];
    }
    $class = get_addon_class($name);
    if (class_exists($class)) {
        $_addons[$name] = new $class();

        return $_addons[$name];
    } else {
        return;
    }
}

/**
 * 插件显示内容里生成访问插件的url.
 *
 * @param  string  $url  地址 格式：插件名/控制器/方法
 * @param  array  $vars  变量参数
 * @param  bool|string  $suffix  生成的URL后缀
 * @param  bool|string  $domain  域名
 *
 * @return bool|string
 */
function addon_url($url, $vars = [], $suffix = true, $domain = false)
{
    $url = ltrim($url, '/');
    $addon = substr($url, 0, stripos($url, '/'));
    if (! is_array($vars)) {
        parse_str($vars, $params);
        $vars = $params;
    }
    $params = [];
    foreach ($vars as $k => $v) {
        if (substr($k, 0, 1) === ':') {
            $params[$k] = $v;
            unset($vars[$k]);
        }
    }
    $val = "@addons/{$url}";
    $config = get_addon_config($addon);

    $rewrite = $config && isset($config['rewrite']) && $config['rewrite'] ? $config['rewrite'] : [];

    if ($rewrite) {
        $path = substr($url, stripos($url, '/') + 1);
        if (isset($rewrite[$path]) && $rewrite[$path]) {
            $val = $rewrite[$path];
            array_walk($params, function ($value, $key) use (&$val) {
                $val = str_replace("[{$key}]", $value, $val);
            });
            $val = str_replace(['^', '$'], '', $val);
            if (substr($val, -1) === '/') {
                $suffix = false;
            }
        } else {
            // 如果采用了域名部署,则需要去掉前两段
            /*if ($indomain && $domainprefix) {
                $arr = explode("/", $val);
                $val = implode("/", array_slice($arr, 2));
            }*/
        }
    } else {
        // 如果采用了域名部署,则需要去掉前两段
        /*if ($indomain && $domainprefix) {
            $arr = explode("/", $val);
            $val = implode("/", array_slice($arr, 2));
        }*/
        foreach ($params as $k => $v) {
            $vars[substr($k, 1)] = $v;
        }
    }
    $url = url($val, [], $suffix, $domain).($vars ? '?'.http_build_query($vars) : '');
    $url = preg_replace("/\/((?!index)[\w]+)\.php\//i", '/', $url);

    return $url;
}


if (! function_exists('input_token')) {
    /**
     * 生成表单令牌.
     *
     * @param  string  $name  令牌名称
     *
     * @return string
     */
    function input_token($name = '__token__')
    {
        return '<input type="hidden" name="'.$name.'" value="'.token($name).'" />';
    }
}
if (! function_exists('parseName')) {
    function parseName($name, $type = 0, $ucfirst = true)
    {
        if ($type) {
            $name = preg_replace_callback('/_([a-zA-Z])/', function ($match) {
                return strtoupper($match[1]);
            }, $name);

            return $ucfirst ? ucfirst($name) : lcfirst($name);
        }

        return strtolower(trim(preg_replace('/[A-Z]/', '_\\0', $name), '_'));
    }
}
if (! function_exists('__')) {

    /**
     * 获取语言变量值
     *
     * @param  string  $name  语言变量名
     * @param  array  $vars  动态变量值
     * @param  string  $lang  语言
     *
     * @return mixed
     */
    function __($name, $vars = [], $lang = '')
    {
        if (is_numeric($name) || ! $name) {
            return $name;
        }
        if (! is_array($vars)) {
            $vars = func_get_args();
            array_shift($vars);
            $lang = '';
        }

        return Lang::get($name, $vars, $lang);
    }
}

if (! function_exists('format_bytes')) {

    /**
     * 将字节转换为可读文本.
     *
     * @param  int  $size  大小
     * @param  string  $delimiter  分隔符
     *
     * @return string
     */
    function format_bytes($size, $delimiter = '')
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        for ($i = 0; $size >= 1024 && $i < 6; $i++) {
            $size /= 1024;
        }

        return round($size, 2).$delimiter.$units[$i];
    }
}

if (! function_exists('cdnurl')) {

    /**
     * 获取上传资源的CDN的地址
     *
     * @param  string  $url  资源相对地址
     * @param  bool  $domain  是否显示域名 或者直接传入域名
     *
     * @return string
     */
    function cdnurl($url, $domain = false)
    {
        // $regex = "/^((?:[a-z]+:)?\/\/|data:image\/)(.*)/i";
        // $url = preg_match($regex, $url) ? $url : \think\facade\Config::get('upload.cdnurl').$url;
        // if ($domain && ! preg_match($regex, $url)) {
        //     $domain = is_bool($domain) ? request()->domain() : $domain;
        //     $url = $domain.$url;
        // }

        return $url;
    }
}

if (!function_exists('deal_domain')) {
    function deal_domain($value)
    {
        $uploadConfig = sysconfig('upload');
        $domain = Request::domain();
        switch ($uploadConfig['upload_type']) {
            case 'alioss':
                $domain = $uploadConfig['alioss_domain'];
                break;
            case 'qnoss':
                $domain = $uploadConfig['qnoss_domain'];
                break;
            case 'txoss':
                $domain = $uploadConfig['txcos_region'];
                break;
        }
        if (strpos($value, $domain) !== false) {
            $value = remove_images_domain($value);
        }
        return $value;
    }
}
if (!function_exists('remove_images_domain')) {
    function remove_images_domain($images, $isarray=0, $field='', $startstr='/upload/')
    {
        if (!$images || empty($images) || $images == '[""]') {
            return $isarray ? [] : '';
        }
        if (isJson($images)) {
            $images = json_decode($images, true);
        }elseif (is_string($images)) {
            $images = explode(',', $images);
        }
        $img = [];
        if (!empty($images)) {
            foreach ($images as $v) {
                if (empty($field)) {
                    if (!$v) {
                        continue;
                    }
                    $img[] = $v;// strstr($v, $startstr);
                } else {
                    if (isset($v[$field]) && $v[$field]) {
                        // $v[$field] = strstr($v[$field], $startstr);
                    }
                    $img[] = $v;
                }
            }
        }

        if ($isarray) {
            return $img;
        }else{
            return $img ? $img[0] : '';
        }
    }
}
if (!function_exists('deal_images')) {
    function deal_images($images, $isarray=0, $width=0, $height=0){
        if (!$images || empty($images) || $images == '[""]') {
            return $isarray ? [] : '';
        }
        if (isJson($images)) {
            $images = json_decode($images, true);
        }elseif (is_string($images)) {
            $images = strpos($images, '|') !== false ? explode('|', $images) : explode(',', $images);
        }
        $img = [];
        if (!empty($images)) {
            foreach ($images as $v) {
                if (!$v) {
                    continue;
                } elseif (strpos($v, '/wap/') !== false) {
                    $img[] = Request::domain().$v;
                } else {
                    $uploadConfig = sysconfig('upload');
                    if ($uploadConfig['upload_type'] != 'local') {
                        $domain = Request::domain();
                        switch ($uploadConfig['upload_type']) {
                            case 'qnoss':
                                $domain = $uploadConfig['qnoss_domain'];
                                break;
                            case 'alioss':
                                $domain = $uploadConfig['alioss_domain'];
                                break;
                            case 'txoss':
                                $domain = $uploadConfig['txcos_region'];
                                break;
                        }
                        $img[] = $domain.$v;
                    } elseif (file_exists(rtrim(ROOT_PATH,'/').'/public'.$v)) {
                        $img[] = Request::domain().$v;
                    }
                }
            }
        }
        if ($isarray) {
            return $img;
        }else{
            return $img ? $img[0] : '';
        }
    }
}
/**
 * 判断是否json
     */
if (!function_exists('isJson')) {
    function isJson($data = '', $assoc = true) {
        if (is_array($data)) return false;
        $firststr = substr($data, 0, 1);
        if ($firststr != '{' && $firststr != '[') return false;
        
        $data = json_decode($data, $assoc);
        if ($data && (is_object($data)) || (is_array($data) && !empty(current($data)))) {
            return true;
        }
        return false;
    }
}
if (! function_exists('is_really_writable')) {

    /**
     * 判断文件或文件夹是否可写.
     *
     * @param  string  $file  文件或目录
     *
     * @return bool
     */
    function is_really_writable($file)
    {
        if (DIRECTORY_SEPARATOR === '/') {
            return is_writable($file);
        }
        if (is_dir($file)) {
            $file = rtrim($file, '/').'/'.md5(mt_rand());
            if (($fp = @fopen($file, 'ab')) === false) {
                return false;
            }
            fclose($fp);
            @chmod($file, 0777);
            @unlink($file);

            return true;
        } elseif (! is_file($file) or ($fp = @fopen($file, 'ab')) === false) {
            return false;
        }
        fclose($fp);

        return true;
    }
}

if (! function_exists('rmdirs')) {

    /**
     * 删除文件夹.
     *
     * @param  string  $dirname  目录
     * @param  bool  $withself  是否删除自身
     *
     * @return bool
     */
    function rmdirs($dirname, $withself = true)
    {
        if (! is_dir($dirname)) {
            return false;
        }
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dirname, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($files as $fileinfo) {
            $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
            $todo($fileinfo->getRealPath());
        }
        if ($withself) {
            @rmdir($dirname);
        }

        return true;
    }
}

if (! function_exists('copydirs')) {

    /**
     * 复制文件夹.
     *
     * @param  string  $source  源文件夹
     * @param  string  $dest  目标文件夹
     */
    function copydirs($source, $dest)
    {
        if (! is_dir($dest)) {
            mkdir($dest, 0755, true);
        }
        foreach (
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($source, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::SELF_FIRST
            ) as $item
        ) {
            if ($item->isDir()) {
                $sontDir = $dest.DIRECTORY_SEPARATOR.$iterator->getSubPathName();
                if (! is_dir($sontDir)) {
                    mkdir($sontDir, 0755, true);
                }
            } else {
                copy($item, $dest.DIRECTORY_SEPARATOR.$iterator->getSubPathName());
            }
        }
    }
}

if (! function_exists('mb_ucfirst')) {
    function mb_ucfirst($string)
    {
        return mb_strtoupper(mb_substr($string, 0, 1)).mb_strtolower(mb_substr($string, 1));
    }
}

if (!function_exists('set_qrcode')) {
    function set_qrcode($user_id, $qrcode=null, $params=[])
    {
        $user_id = $user_id ?? 0;
        $marketer_id = $params['marketer_id'] ?? null;
        $service_id = $params['service_id'] ?? null;
        $store_id = $params['store_id'] ?? null;
        $path = '';
        if ($service_id) {
            $path = ROOT_PATH."public".DS."upload".DS."serviceqr";
            $filename = "service".$service_id.$user_id."666qr.jpg";
        }  elseif ($store_id) {
            $path = ROOT_PATH."public".DS."upload".DS."storeqr";
            $filename = "/user".$store_id.".jpg";
        } elseif ($user_id) {
            $path = ROOT_PATH."public".DS."upload".DS."userqr";
            $filename = "/user".$user_id.".jpg";
        }
        // $path = str_replace('\\', '/', $path);
        if(!is_dir($path)) {
            mkdir($path , 0777);
        }

        $path .= $filename;
        if (!file_exists($path)) {
            if (!$qrcode) {
                return false;
            }
            $file = fopen($path,"w");//创建件准备写入，文件名xcxcode/wxcode1.jpg为自定义
            fwrite($file,$qrcode);//写入
            fclose($file);//关闭
        } 

        return request()->domain().(strstr($path, '/upload/'));
    }
}

if (! function_exists('addtion')) {

    /**
     * 附加关联字段数据.
     *
     * @param  array  $items  数据列表
     * @param  mixed  $fields  渲染的来源字段
     *
     * @return array
     */
    function addtion($items, $fields)
    {
        if (! $items || ! $fields) {
            return $items;
        }
        $fieldsArr = [];
        if (! is_array($fields)) {
            $arr = explode(',', $fields);
            foreach ($arr as $k => $v) {
                $fieldsArr[$v] = ['field' => $v];
            }
        } else {
            foreach ($fields as $k => $v) {
                if (is_array($v)) {
                    $v['field'] = isset($v['field']) ? $v['field'] : $k;
                } else {
                    $v = ['field' => $v];
                }
                $fieldsArr[$v['field']] = $v;
            }
        }
        foreach ($fieldsArr as $k => &$v) {
            $v = is_array($v) ? $v : ['field' => $v];
            $v['display'] = isset($v['display']) ? $v['display'] : str_replace(['_ids', '_id'], ['_names', '_name'],
                $v['field']);
            $v['primary'] = isset($v['primary']) ? $v['primary'] : '';
            $v['column'] = isset($v['column']) ? $v['column'] : 'name';
            $v['model'] = isset($v['model']) ? $v['model'] : '';
            $v['table'] = isset($v['table']) ? $v['table'] : '';
            $v['name'] = isset($v['name']) ? $v['name'] : str_replace(['_ids', '_id'], '', $v['field']);
        }
        unset($v);
        $ids = [];
        $fields = array_keys($fieldsArr);
        foreach ($items as $k => $v) {
            foreach ($fields as $m => $n) {
                if (isset($v[$n])) {
                    $ids[$n] = array_merge(isset($ids[$n]) && is_array($ids[$n]) ? $ids[$n] : [], explode(',', $v[$n]));
                }
            }
        }
        $result = [];
        foreach ($fieldsArr as $k => $v) {
            if ($v['model']) {
                $model = new $v['model']();
            } else {
                $model = $v['name'] ? \think\facade\Db::name($v['name']) : \think\facade\Db::table($v['table']);
            }
            $primary = $v['primary'] ? $v['primary'] : $model->getPk();
            $result[$v['field']] = $model->where($primary, 'in',
                $ids[$v['field']])->column("{$primary},{$v['column']}");
        }

        foreach ($items as $k => &$v) {
            foreach ($fields as $m => $n) {
                if (isset($v[$n])) {
                    $curr = array_flip(explode(',', $v[$n]));

                    $v[$fieldsArr[$n]['display']] = implode(',', array_intersect_key($result[$n], $curr));
                }
            }
        }

        return $items;
    }
}

if (! function_exists('var_export_short')) {

    /**
     * 返回打印数组结构.
     *
     * @param  string  $var  数组
     * @param  string  $indent  缩进字符
     *
     * @return string
     */
    function var_export_short($var, $indent = '')
    {
        switch (gettype($var)) {
            case 'string':
                return '"'.addcslashes($var, "\\\$\"\r\n\t\v\f").'"';
            case 'array':
                $indexed = array_keys($var) === range(0, count($var) - 1);
                $r = [];
                foreach ($var as $key => $value) {
                    $r[] = "$indent    "
                        .($indexed ? '' : var_export_short($key).' => ')
                        .var_export_short($value, "$indent    ");
                }

                return "[\n".implode(",\n", $r)."\n".$indent.']';
            case 'boolean':
                return $var ? 'TRUE' : 'FALSE';
            default:
                return var_export($var, true);
        }
    }
}

if (! function_exists('letter_avatar')) {
    /**
     * 首字母头像.
     *
     * @param $text
     *
     * @return string
     */
    function letter_avatar($text)
    {
        $total = unpack('L', hash('adler32', $text, true))[1];
        $hue = $total % 360;
        [$r, $g, $b] = hsv2rgb($hue / 360, 0.3, 0.9);

        $bg = "rgb({$r},{$g},{$b})";
        $color = '#ffffff';
        $first = mb_strtoupper(mb_substr($text, 0, 1));
        $src = base64_encode('<svg xmlns="http://www.w3.org/2000/svg" version="1.1" height="100" width="100"><rect fill="'.$bg.'" x="0" y="0" width="100" height="100"></rect><text x="50" y="50" font-size="50" text-copy="fast" fill="'.$color.'" text-anchor="middle" text-rights="admin" alignment-baseline="central">'.$first.'</text></svg>');
        $value = 'data:image/svg+xml;base64,'.$src;

        return $value;
    }
}

if (! function_exists('hsv2rgb')) {
    function hsv2rgb($h, $s, $v)
    {
        $r = $g = $b = 0;

        $i = floor($h * 6);
        $f = $h * 6 - $i;
        $p = $v * (1 - $s);
        $q = $v * (1 - $f * $s);
        $t = $v * (1 - (1 - $f) * $s);

        switch ($i % 6) {
            case 0:
                $r = $v;
                $g = $t;
                $b = $p;
                break;
            case 1:
                $r = $q;
                $g = $v;
                $b = $p;
                break;
            case 2:
                $r = $p;
                $g = $v;
                $b = $t;
                break;
            case 3:
                $r = $p;
                $g = $q;
                $b = $v;
                break;
            case 4:
                $r = $t;
                $g = $p;
                $b = $v;
                break;
            case 5:
                $r = $v;
                $g = $p;
                $b = $q;
                break;
        }

        return [
            floor($r * 255),
            floor($g * 255),
            floor($b * 255),
        ];
    }
}

if (! function_exists('list_sort_by')) {
    /**
     * 对查询结果集进行排序.
     *
     * @param  array  $list  查询结果
     * @param  string  $field  排序的字段名
     * @param  string  $sortby  排序类型 asc正向排序 desc逆向排序 nat自然排序
     *
     * @return array|bool
     */
    function list_sort_by($list, $field, $sortby = 'asc')
    {
        if (is_array($list)) {
            $refer = $resultSet = [];
            foreach ($list as $i => $data) {
                $refer[$i] = &$data[$field];
            }
            switch ($sortby) {
                case 'asc': // 正向排序
                    asort($refer);
                    break;
                case 'desc':// 逆向排序
                    arsort($refer);
                    break;
                case 'nat': // 自然排序
                    natcasesort($refer);
                    break;
            }
            foreach ($refer as $key => $val) {
                $resultSet[] = &$list[$key];
            }

            return $resultSet;
        }

        return false;
    }
}

if(! function_exists('get_around')) {

    /**
     * Desc: 根据经纬度，半径范围获取附近
     * @param $longitude 经度
     * @param $latitude 纬度
     * @param $raidus 半径范围(单位：米)
     * @return array
     */
    function get_around($longitude, $latitude, $raidus)
    {

        $PI = 3.14159265;
        $degree = (24901 * 1609) / 360.0;
        $dpmLat = 1 / $degree;
        $radiusLat = $dpmLat * $raidus;

        $minLat = $latitude - $radiusLat;
        $maxLat = $latitude + $radiusLat;
        $mpdLng = $degree * cos($latitude * ($PI / 180));
        $dpmLng = 1 / $mpdLng;
        $radiusLng = $dpmLng * $raidus;
        $minLng = $longitude - $radiusLng;
        $maxLng = $longitude + $radiusLng;
        return array('minLng' => (string)$minLng, 'maxLng' => (string)$maxLng, 'minLat' => (string)$minLat, 'maxLat' => (string)$maxLat);
    }

}
if (! function_exists('get_distance')) {
    /**
     * 根据经纬度算距离，返回结果单位是公里，先纬度，后经度
     * @param $lat1
     * @param $lng1
     * @param $lat2
     * @param $lng2
     * @return float|int
     */
    function get_distance($lat1, $lng1, $lat2, $lng2)
    {
        $EARTH_RADIUS = 6378.137;
        $radLat1 = $lat1 * M_PI / 180.0;
        $radLat2 = $lat2 * M_PI / 180.0;
        $a = $radLat1 - $radLat2;
        $b = $lng1 * M_PI / 180.0 - $lng2 * M_PI / 180.0;
        $s = 2 * asin(sqrt(pow(sin($a / 2), 2) + cos($radLat1) * cos($radLat2) * pow(sin($b / 2), 2)));
        $s = $s * $EARTH_RADIUS;
        $s = round($s * 10000) / 10000;
        return $s;
    }
}
if (! function_exists('DataReturn')){
    /**
     * [DataReturn 公共返回数据]
     * @param    [string]       $msg  [提示信息]
     * @param    [int]          $code [状态码]
     * @param    [mixed]        $data [数据]
     * @return   [json]               [json数据]
     */
    function DataReturn($msg = '', $code = 0, $data = '')
    {


        if(isset($msg['info']))
        {
                // success模式下code=0, error模式下code参数-1
            $result = array('msg'=>$msg['info'], 'code'=>-1, 'data'=>'');

        }


        // 默认情况下，手动调用当前方法
        if(empty($result))
        {
            $result = array('msg'=>$msg, 'code'=>$code, 'data'=>$data);
        }

        // 错误情况下，防止提示信息为空
        if($result['code'] != 0 && empty($result['msg']))
        {
            $result['msg'] = '操作失败';
        }

        return $result;
    }
}
if (!function_exists('get_array_by_value')) {
    function get_array_by_value($array, $search_key, $search_value) {
        $result = [];
        foreach ($array as $v) {
            if (isset($v[$search_key]) && $v[$search_key] == $search_value) {
                $result[] = $v;
            }
        }
        return $result;
    }
}
/**
 * 获取二维数组中最大或最小值所在的一维数组
 */
if (!function_exists('')) {
    function get_min_or_max($data, $search_key, $type='max')
    {
        $searchDates  = array_column($data, $search_key);
        $mKey = array_search($type == 'max' ? max($searchDates) : min($searchDates), $searchDates);
        return $data[$mKey];
    }
}

if (!function_exists('GS')){
    /**
     * [GS 获取缓存]
     * @param    [string]          $key             [缓存key]
     * @param    [integer]         $expires_time    [默认过期时间0长期有效（单位秒）]
     * @param    [boolean]         $is_filem_time   [是否返回文件上一次更新时间]
     * @return   [boolean|mixed]                    [没数据false, 则数据]
     */
    function GS($key, $expires_time = 0, $is_filem_time = false)
    {
        if(empty($key))
        {
            return false;
        }
        $data = cache($key);
        if($data !== null)
        {
            $expires_time = intval($expires_time);
            if($expires_time > 0)
            {
                if($data['cache_time']+$expires_time < time())
                {
                    return false;
                }
            }
            return $data;
        }
        return false;
    }
}

if (!function_exists('SS')){
    /**
     * [SS 设置缓存]
     * @param    [string]              $key  [缓存key]
     * @param    [mixed]               $data [需要存储的数据]
     * @return   [boolean]                   [成功true, 失败false]
     */
    function SS($key, $data)
    {
        if(empty($key) || empty($data))
        {
            return false;
        }

        $data['cache_time'] = time();
        return cache($key, $data);
    }
}
if (!function_exists('PriceNumberFormat')){
    /**
     * 金额格式化
     * @param   [float]         $value     [金额]
     * @param   [int]           $decimals  [保留的位数]
     * @param   [string]        $dec_point [保留小数分隔符]
     */
    function PriceNumberFormat($value, $decimals = 2, $dec_point = '.')
    {
        if(!empty($value))
        {
            return number_format($value, $decimals, $dec_point, '');
        }
        return 0.00;
    }

}
if (!function_exists('exec_command')) {
    function exec_command($command, $data = [], $status = 1)
    {
        $datas = ' ';
        foreach ($data as $k => $v) {
            if ('' !== trim($v))
                $datas .= "--" . $k . "=" . $v . " ";
        }
        $datas = rtrim($datas, " ");
        $command .= $datas;
//        if (file_exists('/usr/local/php-5.6')) {
//            $command_str = "/usr/local/php-5.6/bin/php -c /home/wwwroot/web/etc/amh-php.ini /home/wwwroot/web/domain/sijiawx/web/think " . $command;
//        } else {
//            $command_str = "/usr/local/php-7.2/bin/php -c /home/wwwroot/web/etc/amh-php.ini /home/wwwroot/web/domain/sijia/web/think " . $command;
//        }
        $command_str = "php think " . $command;
        if ($status) {
            $command_str .= " > /dev/null &";
        }
        exec($command_str);
    }
}


/**
 * 判断否为UTF-8编码
 *
 * @param $str
 * @return bool
 */
if (!function_exists('is_utf8')) {
    function is_utf8($str)
    {
        $len = strlen($str);
        for ($i = 0; $i < $len; $i++) {
            $c = ord($str[$i]);
            if ($c > 128) {
                if (($c > 247)) {
                    return false;
                } elseif ($c > 239) {
                    $bytes = 4;
                } elseif ($c > 223) {
                    $bytes = 3;
                } elseif ($c > 191) {
                    $bytes = 2;
                } else {
                    return false;
                }
                if (($i + $bytes) > $len) {
                    return false;
                }
                while ($bytes > 1) {
                    $i++;
                    $b = ord($str[$i]);
                    if ($b < 128 || $b > 191) {
                        return false;
                    }
                    $bytes--;
                }
            }
        }
        return true;
    }
}
/**
 * 判断是否用base64进行encode过
 *
 * @param $str
 * @return bool
 */
if (!function_exists('check_base64')) {
    function check_base64($str)
    {
        if (is_utf8(base64_decode($str)) && base64_decode($str) != '') {
            return true;
        }
        return false;
    }
}
if (!function_exists('addNotifyLog')) {
    function addNotifyLog ($file_name, $data, $extend=[]) {
        if ($file_name && ($data || $extend)) {
            $file_path = ROOT_PATH.'log/'.$file_name.'/';
            !is_dir($file_path) && mkdir($file_path, 0755, true);

            file_put_contents($file_path.date('Ymd').'.log', "\n".json_encode($data).'  '.json_encode($extend), FILE_APPEND);
        }
    }
}
if (!function_exists('requestPost')) {
    function requestPost($url, $param, $method = "POST")
    {
        if (empty($url) or empty($param)) {
            throw new Exception('参数异常');
        }
        if (!empty($param) and is_array($param)) {
            $param = urldecode(json_encode($param));
        } else {
            $param = strval($param);
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);     //  不进行ssl 认证
        if (strcmp($method, "POST") == 0) {  // POST 操作
            curl_setopt($ch, CURLOPT_POST, true);
        } else if (strcmp($method, "DELETE") == 0) { // DELETE操作
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        }
        curl_setopt($ch, CURLOPT_POSTFIELDS, $param);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-type: Application/json'));
        $result = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if (empty($result)) {
            return false;
        }
        return $result;
    }
}
if (!function_exists('checkRefund')) {
    function checkRefund($activity, $starttime)
    {
        if ($activity['refund_switch'] == 1 && time() > (($starttime ?: 0) + $activity['refund_day']*86400)) {
            return true;
        }
        return false;
    }
}

if (!function_exists('getImg')) {
    /*
*@通过curl方式获取指定的图片到本地
*@ 完整的图片地址
*@ 要存储的文件名
*/
    function getImg($url = "", $filename = "")
    {
        //去除URL连接上面可能的引号
        $hander = curl_init();
        $fp = fopen($filename, 'wb');
        curl_setopt($hander, CURLOPT_URL, $url);
        curl_setopt($hander, CURLOPT_FILE, $fp);
        curl_setopt($hander, CURLOPT_HEADER, 0);
        curl_setopt($hander, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($hander, CURLOPT_TIMEOUT, 60);
        curl_exec($hander);
        curl_close($hander);
        fclose($fp);
        return true;
    }
}

if (!function_exists('isMobile')) {
    function isMobile() {
        // 如果有HTTP_X_WAP_PROFILE则一定是移动设备
        if (isset ($_SERVER['HTTP_X_WAP_PROFILE'])) {
            return true;
        }
        // 如果via信息含有wap则一定是移动设备
        if (isset ($_SERVER['HTTP_VIA'])) {
            // 找不到为flase,否则为true
            return stristr($_SERVER['HTTP_VIA'], "wap") ? true : false;
        }
        // 脑残法，判断手机发送的客户端标志,兼容性有待提高
        if (isset ($_SERVER['HTTP_USER_AGENT'])) {
            $clientkeywords = array ('nokia', 'sony', 'ericsson', 'mot', 'samsung', 'htc', 'sgh', 'lg', 'sharp', 'sie-', 'philips',
                'panasonic', 'alcatel', 'lenovo', 'iphone', 'ipod', 'blackberry', 'meizu', 'android', 'netfront',
                'symbian', 'ucweb', 'windowsce', 'palm', 'operamini', 'operamobi', 'openwave', 'nexusone', 'cldc',
                'midp', 'wap', 'mobile');
            // 从HTTP_USER_AGENT中查找手机浏览器的关键字
            if (preg_match("/(" . implode('|', $clientkeywords) . ")/i", strtolower($_SERVER['HTTP_USER_AGENT']))) {
                return true;
            }
        }

        // 协议法，因为有可能不准确，放到最后判断
        if (isset ($_SERVER['HTTP_ACCEPT']))
        {
            // 如果只支持wml并且不支持html那一定是移动设备
            // 如果支持wml和html但是wml在html之前则是移动设备
            if ((strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') !== false) && (strpos($_SERVER['HTTP_ACCEPT'], 'text/html') === false || (strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') < strpos($_SERVER['HTTP_ACCEPT'], 'text/html')))) {
                return true;
            }
        }
        return false;
    }
}