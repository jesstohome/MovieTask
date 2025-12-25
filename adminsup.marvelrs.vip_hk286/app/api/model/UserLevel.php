<?php

namespace app\api\model;

use app\common\model\TimeModel;

/**
 * 会员等级
 */
class UserLevel extends TimeModel
{
    protected $deleteTime = 'delete_time';

    // 追加属性
    protected $append = [
    ];

    /**
     * 获取用户当前会员等级
     */
    public static function getLevel()
    {
        $auth = \app\common\library\Auth::instance();

        return self::where('level', $auth->level)->order('id asc')->find();
    }

}
