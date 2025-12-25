<?php

namespace app\admin\model\task;

use app\common\model\TimeModel;
use think\Exception;
use think\facade\Db;

class TaskUserTask extends TimeModel
{

    protected $name = "task_user_task";

    protected $deleteTime = 'delete_time';


    public function save_data($user, $task_id)
    {
        $task = \app\admin\model\task\TaskTask::find($task_id);
        if (empty($task) || $task->status != 1) {
            throw new Exception('任务不存在');
        }
        $insert = [
            'sn' => 'EL'.date('YmdHis').rand(100, 999),
            'user_id' => $user->id,
            'task_id' => $task->id,
            'name' => $task['name'],
            'proportion' => $task['proportion'],
            'status' => 1,
            'total_num' => count($task->goods),
        ];


        Db::startTrans();
        try {
            $userTask = $this->create($insert);
            if ($userTask === false) {
                return  false;
            }
            $inserts = [];
            foreach ($task->goods as $good) {
                $inserts[] = [
                    'u_task_id' => $userTask->id,
                    'user_id' => $user->id,
                    'image' => $good['image'],
                    'name' => $good['name'],
                    'from' => $good['from'],
                    'sort' => $good['sort'],
                    'price' => $good['price'],
                    'number' => $good['number'],
                    'status' => 1,
                ];
            }
            if ($inserts) {
                (new TaskOrder())->saveAll($inserts);
            }

            Db::commit();
        } catch (\Exception $e) {
            Db::rollback();
            throw new Exception($e->getMessage() ?: '提交失败');
        }
        return true;
    }

    public function user()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_id', 'id');
    }
}