<?php

namespace app\api\model;

use app\common\model\TimeModel;

/**
 * 意见反馈
 */
class Feedback extends TimeModel
{
    protected $deleteTime = 'delete_time';

    // 追加属性
    protected $append = [
    ];

    /**
     * 添加意见反馈
     * @param $params
     * @return void
     */
    public function save_data($params)
    {
        $auth = \app\common\library\Auth::instance();

        $insert = [
            'user_id' => $auth->id,
            'kind' => $params['kind'],
            'content' => $params['content'],
            'images' => $params['images'],
        ];
        return $this->create($insert) ? true : false;
    }
}
