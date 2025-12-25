<?php

namespace app\agent\model\task;

use app\common\model\TimeModel;

class TaskOrder extends TimeModel
{

    protected $name = "task_order";

    protected $deleteTime = "delete_time";


    public function user()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_id', 'id');
    }

    public function usertask()
    {
        return $this->belongsTo(TaskUserTask::class, 'u_task_id', 'id');
    }

}