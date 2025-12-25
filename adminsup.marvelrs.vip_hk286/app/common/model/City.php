<?php

namespace app\common\model;

/**
 * 短信验证码
 */
class City extends TimeModel
{
    protected  $name = 'city';
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = false;
    protected $updateTime = false;
    // 追加属性
    protected $append = [
    ];
}
