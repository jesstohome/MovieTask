<?php

namespace app\common\model;


/**
 * 会员模型.
 */
class UserAsk extends TimeModel
{
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'int';
    // 定义时间戳字段名
    protected $createTime = 'createtime';
    protected $deleteTime = false;
    // 追加属性
    protected $append = [

    ];
    
    public function getCreateTimeAttr($value)
    {
        return $value ? date('Y-m-d H:i:s', $value) : $value;
    }
    public function getStatusList()
    {
        return [0=>'未派单', 1=>'已派单'];
    }
    
    public function user()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_id', 'id');
    }



}
