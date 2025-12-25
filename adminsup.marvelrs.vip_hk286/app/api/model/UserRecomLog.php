<?php

namespace app\api\model;

use app\common\model\TimeModel;
use app\common\model\User;
use app\exception\Exception;
use think\facade\Db;

/**
 * 会员邀请记录
 */
class UserRecomLog extends TimeModel
{
    // 追加属性
    protected $append = [
    ];

    /**
     * 邀请列表
     * @param $user_id
     * @return void
     */
    public function list_data($user_id)
    {
        return $this->withJoin(['user'=>['id', 'nickname', 'avatar', 'order_money']])
                    ->where('user_recom_log.user_pid', $user_id)->order('id desc')->select()->each(function ($row) {
                        $row->user->nickname = substr_replace($row->user->nickname, '***', 3, 4);
            });
    }

    /**
     * 添加记录
     */
    public static function addLog($user)
    {
        $ppid = $pppid = 0;
        if ($user->user_pid) {
            $recomLog = self::where('user_id', $user->user_pid)->order('id desc')->find();
            if ($recomLog) {
                $ppid = $recomLog->user_pid;
                $pppid = $recomLog->user_ppid;
            }
        }
        $insert = [
            'user_id' => $user->id,
            'user_pid' => $user->user_pid,
            'user_ppid' => $ppid,
            'user_pppid' => $pppid,
            'award_money' => sysconfig('amount', 'recom_earn'),
            'agent_id' => $user->agent_id,
            'agent_tree' => $user->agent_tree,
        ];

        return self::create($insert);
    }

    /**
     * 会员变为有效会员
     * @param $user_id
     * @return void
     */
    public static function validUser($user_id)
    {
        $user = User::find($user_id);
        if (!$user->valid_time) {
            $user->valid_time = time();
            $user->save();
        }
        return self::where('user_id', $user_id)->where('status', 0)->order('id desc')->update(['status'=>1, 'valid_time'=>time()]);
    }

    /**
     * 领取奖励
     */
    public function takeAward($user_id, $recom_id)
    {
        $info = $this->find($recom_id);
        if (empty($info) || $info->user_pid != $user_id || $info->status != 1 || $info->award_status == 1) {
            throw new Exception(__('The reward you selected does not exist or has been claimed'));
        }

        Db::startTrans();
        try {
            $info->award_status = 1;
            $info->take_time = time();
            $info->save();

            if ($info === false) {
                throw new Exception(__('Get the failure'));
            }
            User::money($info->award_money, $info->user_pid, 'Recom friend get earn', 'recom', ['recom_log_id'=>$info->id]);

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception(__('Get the failure'));
        }
        return true;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
