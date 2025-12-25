<?php

namespace app\api\model;

use app\common\model\TimeModel;

/**
 * 文章单页
 */
class Pages extends TimeModel
{
    protected $deleteTime = 'delete_time';

    // 追加属性
    protected $append = [
    ];

    public function getContentAttr($value)
    {
        return $value ? htmlspecialchars_decode($value) : $value;
    }
}
