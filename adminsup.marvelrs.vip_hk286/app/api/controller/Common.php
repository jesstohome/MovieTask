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

namespace app\api\controller;

use think\App;
use think\facade\Config;
//use app\common\model\Area;
use app\common\model\Version;
use app\common\controller\Api;
//use app\common\model\Attachment;
use think\facade\Event;
use app\api\service\AreaService;
use EasyAdmin\upload\Uploadfile;

/**
 * 公共接口.
 */
class Common extends Api
{
    protected $noNeedLogin = ['init', 'app_download', 'get_avatar', 'getCity', 'banner', 'pages', 'banklist', 'download'];
    protected $noNeedRight = '*';

    public function init()
    {

        $this->success('', ['version'=> sysconfig('site','site_version'), 'download_url'=>request()->domain().'/index/index/download.html']);
    }

    /**
     * APP下载信息
     * @return void
     */
    public function app_download()
    {
        $data = [
            'android_download_url' => sysconfig('site', 'android_downurl'),
            'ios_download_url' => sysconfig('site', 'ios_downurl'),
        ];
        $this->success('', $data);
    }

    /**
     * 獲取頭像列表
     * @return void
     */
    public function get_avatar()
    {
        $list = [];
        for ($i=1; $i<=6; $i++) {
            $list[] = request()->domain()."/upload/avatar/$i.jpg";
        }

        $this->success('', $list);
    }

    /**
     * 上传文件.
     * @ApiMethod (POST)
     *
     * @param  File  $file  文件流
     */
    public function upload()
    {
        $data = [
            'upload_type' => $this->request->post('upload_type'),
            'file'        => $this->request->file('file'),
        ];
        $uploadConfig = sysconfig('upload');
        empty($data['upload_type']) && $data['upload_type'] = $uploadConfig['upload_type'];
        $rule = [
            'upload_type|'.__('The specified upload type is incorrect') => "in:{$uploadConfig['upload_allow_type']}",
            'file|'.__('File')              => "require|file|fileExt:{$uploadConfig['upload_allow_ext']}|fileSize:{$uploadConfig['upload_allow_size']}",
        ];
        $this->validate($data, $rule);
        try {
            $upload = Uploadfile::instance()
                ->setUploadType($data['upload_type'])
                ->setUploadConfig($uploadConfig)
                ->setFile($data['file'])
                ->save();
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
        if ($upload['save'] == true) {
            $this->success($upload['msg'], ['url' => $upload['url']]);
        } else {
            $this->error($upload['msg']);
        }
    }

    /**
     * 轮播图
     * @return void
     */
    public function banner()
    {
        $kind = $this->request->param('kind/s', 'index_top', 'trim,strip_tags,htmlspecialchars');

        $this->success('', (new \app\api\model\Banner())->list_data($kind));
    }

    /**
     * 文章单页
     * @return void
     */
    public function pages()
    {
        $id = $this->request->param('type/d');
        $lang = request()->header('lang');
//        $this->success('', \app\api\model\Pages::find($id));
        $page = \app\api\model\Pages::where('kind', $id)->where('lang', $lang)->order('id desc')->find();
        if (empty($page)) {
            $page = \app\api\model\Pages::where('kind', $id)->where('lang', 'en')->order('id desc')->find();
        }
        $this->success('成功', $page);
    }

    /**
     * 获取城市地区
     */
    public function getCity()
    {
        $pid = $this->request->param('pid/d');
        $code = $this->request->param('code/d');
        $where = [];
        if ($pid) {
            $where['pid'] = $pid;
        }
        if ($code) {
            $where['province|city'] = $code;
        }
        $city = \think\facade\Db::name('city')->where($where ?: ['pid'=>1])->field('id,name as label, code as value')->select();
        if (empty($city->toArray())) {
            $where = [];
            if ($pid) {
                $where['id'] = $pid;
            }
            if ($code) {
                $where['code'] = $code;
            }
            $city = \think\facade\Db::name('city')->where($where)->field('id,name as label, code as value')->select();
        }
        $this->success('', $city);
    }


    /**
     * 意见反馈
     */
    public function feedback()
    {
        $param = $this->request->request();
        $rule = [
//            'kind|问题点'  => 'require',
            'content|'.__('neirongbunengweikong')  => 'require',
            // 'images|截图或照片'  => 'images',
        ];
        $validate = \think\facade\Validate::rule($rule);
        if (!$validate->check($param)) {
            $this->error($validate->getError());
        }
        $result = (new \app\api\model\Feedback())->save_data($this->auth->id, $param);
        if ($result === false) {
            $this->success(__('Submit success'));
        }
        $this->success(__('Submit fail'));
    }

    /**
     * 银行列表
     * @return string
     * @throws \Exception
     */
    public function banklist()
    {

        $this->success('', \app\common\model\Bankcard::list_data());
    }

    /**
     * app下载信息
     */
    public function download()
    {
        $data = [
            'ios_url' => sysconfig('site', 'ios_downurl'),
            'android_url' => sysconfig('site', 'android_downurl'),
        ];

        $this->success('', $data);
    }
}
