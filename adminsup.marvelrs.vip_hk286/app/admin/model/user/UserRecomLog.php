<?php

namespace app\admin\model\user;

use app\common\model\TimeModel;

class UserRecomLog extends TimeModel
{

    protected $name = "user_recom_log";

    protected $deleteTime = false;

    
    public function agent()
    {
        return $this->belongsTo(\app\admin\model\agent\AgentSystemAdmin::class, 'agent_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_id', 'id');
    }

    public function puser()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_pid', 'id');
    }

}