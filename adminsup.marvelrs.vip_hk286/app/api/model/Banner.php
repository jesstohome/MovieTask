<?php

namespace app\api\model;

use app\common\model\TimeModel;
use think\facade\Lang;

/**
 * 轮播图
 */
class Banner extends TimeModel
{
    protected $deleteTime = 'delete_time';

    // 追加属性
    protected $append = [
    ];

    public function getImageAttr($value)
    {
        return $value ? str_replace(['http://mine.viabtcg.com', 'http://nh.viabtcg.com'], request()->domain(), $value) : $value;
    }

    public function getFtypeAttr($value, $data)
    {
        $image = explode('.', $data['image']);
        return $image && in_array(array_pop($image), ['mp4']) ? 'video' : 'image';
    }

    /**
     * 轮播图列表
     * @param $kind
     * @return void
     */
    public function list_data($kind=null)
    {
        $lang = request()->header('lang');
        $list = $this->where('kind', $kind)->where('lang', $lang ?: 'en')->where('status', 'normal')->field('id,kind,title,image,url,params')->order('sort desc, id desc')->select();
        if ($list->isEmpty()) {
            $list = $this->where('kind', $kind)->where('lang', 'en')->where('status', 'normal')->field('id,kind,title,image,url,params')->order('sort desc, id desc')->select();
        }
        return $list->append(['ftype']);
    }
}
