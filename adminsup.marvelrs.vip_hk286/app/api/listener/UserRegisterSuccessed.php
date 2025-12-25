<?php 
namespace app\api\listener;

use app\admin\model\task\TaskUserTask;
use app\common\model\User;
use fast\Random;

/**
 * 用户注册后事件
 */
class UserRegisterSuccessed
{
    public function handle($user=null)
    {
        // 添加邀请记录
        if ($user->user_pid) {
            \app\api\model\UserRecomLog::addLog($user);
        }

        $registerAward = sysconfig('amount', 'register_award');
        if ($registerAward > 0) {
            User::money($registerAward, $user->id, 'Register award', 'register');
        }

        // 分配 新手任务
        (new TaskUserTask())->save_data($user, 1);
    }

}