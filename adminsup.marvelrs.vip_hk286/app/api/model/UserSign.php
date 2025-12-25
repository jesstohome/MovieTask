<?php

namespace app\api\model;

use app\common\model\TimeModel;
use app\exception\Exception;
use think\facade\Db;

/**
 * 用户签到
 */
class UserSign extends TimeModel
{
    protected $updateTime = false;
    protected $deleteTime = 'delete_time';

    // 追加属性
    protected $append = [
    ];

    /**
     * 签到
     * @return void
     */
    public function addSign()
    {
        $auth = \app\common\library\Auth::instance();

        $today = date('Y-m-d');
        $count = $this->where('user_id', $auth->id)->where('sign_date', $today)->order('id desc')->count();
        if ($count) {
            throw new Exception(__('Today signed'));
        }

        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $lastinfo = $this->where('user_id', $auth->id)->where('sign_date', $yesterday)->order('id desc')->find();

        // 签到金额 需要先 *100 再除100
        $sign_money = rand(sysconfig('amount', 'sign_money_min') * 100, sysconfig('amount', 'sign_money_max') * 100);
        $insert = [
            'user_id' => $auth->id,
            'agent_id' => $auth->agent_id,
            'sign_date' => $today,
            'sign_money' => bcdiv($sign_money, 100, 2),
            'max_sign_nums' => $lastinfo ? bcadd($lastinfo->max_sign_nums, 1) : 1
        ];

        Db::startTrans();
        try {
            $sign = $this->create($insert);
            if ($sign === false) {
                throw new Exception(__('Sign fail'));
            }
            \app\common\model\User::money($sign->sign_money, $auth->id, 'Sign award', 'sign', ['order_id'=>$sign->id]);

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception(__('Sign fail'));
        }
        return true;
    }

    /**
     * 检查是否签到
     */
    public static function checkSign($user_id)
    {
        $count = self::where('user_id', $user_id)->where('sign_date', date('Y-m-d'))->order('id desc')->count();

        return $count ? 1 : 0;
    }
}
