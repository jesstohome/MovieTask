<?php

namespace app\index\controller;

use think\facade\View;
use think\facade\Cookie;
use think\facade\Db;
use app\BaseController;

class Index extends BaseController
{
    protected $noNeedLogin = ['index'];
    protected $noNeedRight = '*';
    protected $layout = '';

    public function index()
    {
        
        //return redirect(request()->domain().'/h5/index.html');
        return redirect(request()->domain().'/admin');
    }

    public function download()
    {
         $qrcode = request()->domain().'/qrcode/build?padding=5&text='.urlencode(request()->domain().'/index/index/download');
         View::assign('qrcode', $qrcode);
         View::assign('download', [
             'android_download_url' => request()->domain().'/'.sysconfig('site', 'android_downurl'),
             'ios_download_url' => request()->domain().'/'.sysconfig('site', 'ios_downurl'),
         ]);
         return View::fetch(isMobile() ? 'index/download/h5' : 'index/download/pc');
    }
}
