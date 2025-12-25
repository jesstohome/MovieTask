<?php

namespace app\api\model;

use app\common\model\TimeModel;

/**
 * 活动产品
 */
class ProductActivity extends TimeModel
{
    protected $deleteTime = 'delete_time';

    // 追加属性
    protected $append = [
    ];

}
