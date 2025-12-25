<?php

namespace app\common\model;

/**
 * 支付数据
 */
class TopupStat extends TimeModel
{

    // 追加属性
    protected $append = [
    ];

    /**
     * @param $user_id   用户
     * @param $level_tree   用户等级树
     */
    public static function save_data($user_id, $agent_id, $agent_tree=0, $pay_time=null)
    {
        $nowtime = $pay_time ?: time();
        $date = date('Y-m-d', $nowtime);

        $topupCount = OrderTopup::where('user_id', $user_id)->whereTime('pay_time', '<=', $nowtime)->where('status', 'payed')->order('id desc')->count();

        if (!$agent_tree) {
            $agent_tree = User::where('id', $user_id)->value('agent_tree');
        }

        $topupStat = self::where('agent_id', $agent_id)->where('date', $date)->order('id desc')->find();
        if (empty($topupStat)) {
            self::create([
                'date' => $date,
                'agent_id' => $agent_id,
                'agent_tree' => $agent_tree,
                'first_nums' => $topupCount > 1 ? 0 : 1,  // 首充 +1
                'more_nums' => $topupCount > 1 ? 1 : 0,   // 复冲 +1
                'create_time' => $nowtime,
                'update_time' => $nowtime,
            ]);
        } else {
            $topupStat->update_time = $nowtime;
            if ($topupCount > 1) {
                $topupStat->more_nums += 1;
                $topupStat->save();
            } else {
                $topupStat->first_nums += 1;
                $topupStat->save();
            }
        }

        return true;
    }
}
