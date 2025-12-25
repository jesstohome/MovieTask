<?php

namespace app\common\model;

use think\facade\Db;

/**
 * 代理统计报表
 */
class AgentStat extends TimeModel
{
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

//    public function save_data($agent)
//    {
//        $insert = [
//            'agent_id' => $agent->id,
//            'user_nums' => User::where('agent_id', $agent->id)->order('id desc')->count(),
//            'new_user_nums' => User::where('agent_id', $agent->id)->whereDay('jointime')->order('id desc')->count(),
//            'active_user_nums' => User::where('agent_id', $agent->id)->whereDay('logintime')->order('id desc')->count(),
//            'topup_nums' => OrderTopup::where('agent_id', $agent->id)->whereDay('pay_time')->where('status', 'payed')->group('user_id')->order('id desc')->count(),
//            'topup_money' => OrderTopup::where('agent_id', $agent->id)->whereDay('pay_time')->where('status', 'payed')->order('id desc')->sum('pay_price'),
//            'cash_nums' => OrderCash::where('agent_id', $agent->id)->whereDay('audit_time')->where('status', 'in', ['pass','traning','traned'])->group('user_id')->order('id desc')->count(),
//            'cash_money' => OrderCash::where('agent_id', $agent->id)->whereDay('audit_time')->where('status', 'in', ['pass','traning','traned'])->order('id desc')->sum('cash_price'),
//            'inc_money' => UserMoneyLog::where('agent_id', $agent->id)->whereDay('create_time')->where('kind', 'money')->where('is_system', 1)->where('money', '>', 0)->order('id desc')->sum('money'),
//            'dec_money' => UserMoneyLog::where('agent_id', $agent->id)->whereDay('create_time')->where('kind', 'money')->where('is_system', 1)->where('money', '<', 0)->order('id desc')->sum('money'),
//            'register_money' => UserMoneyLog::where('agent_id', $agent->id)->whereDay('create_time')->where('kind', 'register')->order('id desc')->sum('money'),
//        ];
//        $insert['dec_money'] = $insert['dec_money'] * -1;
//        $insert['first_topup_nums'] = TopupStat::where('agent_id', $agent->id)->where('date', $adddate)->order('id desc')->value('first_nums') ?: 0;
//        $insert['topup_cash'] = bcsub($insert['topup_money'], $insert['cash_money'], 2);
//
//        $info = $this->where('agent_id', $agent->id)->whereDay('create_time')->order('id desc')->find();
//        Db::startTrans();
//        try {
//            if (empty($info)) {
//                $insert['adddate'] = date('Y-m-d');
//                $this->create($insert);
//            } else {
//                $info->save($insert);
//            }
//
//            Db::commit();
//        } catch (Exception $e) {
//            Db::rollback();
//        }
//
//        return true;
//    }

    public function save_data($agent, $adddate=null)
    {
        $adddate = $adddate ?: date('Y-m-d');

        $endDayTime = strtotime($adddate.' 23:59:59');
        $insert = [
            'agent_id' => $agent->id,
            'user_nums' => User::where('agent_id', $agent->id)->whereTime('jointime', '<=', $endDayTime)->order('id desc')->count(),
            'new_user_nums' => User::where('agent_id', $agent->id)->whereDay('jointime', $adddate)->order('id desc')->count(),
            'active_user_nums' => User::where('agent_id', $agent->id)->whereDay('logintime', $adddate)->order('id desc')->count(),
            'topup_nums' => OrderTopup::where('agent_id', $agent->id)->whereDay('pay_time', $adddate)->where('status', 'payed')->group('user_id')->order('id desc')->count(),
            'topup_money' => OrderTopup::where('agent_id', $agent->id)->whereDay('pay_time', $adddate)->where('status', 'payed')->order('id desc')->sum('pay_price'),
            'cash_nums' => OrderCash::where('agent_id', $agent->id)->whereDay('audit_time', $adddate)->where('status', 'in', ['pass','traning','traned'])->group('user_id')->order('id desc')->count(),
            'cash_money' => OrderCash::where('agent_id', $agent->id)->whereDay('audit_time', $adddate)->where('status', 'in', ['pass','traning','traned'])->order('id desc')->sum('cash_price'),
            'inc_money' => UserMoneyLog::where('agent_id', $agent->id)->whereDay('create_time', $adddate)->where('kind', 'money')->where('is_system', 1)->where('money', '>', 0)->order('id desc')->sum('money'),
            'dec_money' => UserMoneyLog::where('agent_id', $agent->id)->whereDay('create_time', $adddate)->where('kind', 'money')->where('is_system', 1)->where('money', '<', 0)->order('id desc')->sum('money'),
            'register_money' => UserMoneyLog::where('agent_id', $agent->id)->whereDay('create_time', $adddate)->where('kind', 'register')->order('id desc')->sum('money'),
        ];
        $insert['dec_money'] = $insert['dec_money'] * -1;
        $insert['first_topup_nums'] = TopupStat::where('agent_id', $agent->id)->where('date', $adddate)->order('id desc')->value('first_nums') ?: 0;
        $insert['topup_cash'] = bcsub($insert['topup_money'], $insert['cash_money'], 2);

        $info = $this->where('agent_id', $agent->id)->whereDay('create_time', $adddate)->order('id desc')->find();
        Db::startTrans();
        try {
            if (empty($info)) {
                $insert['adddate'] = date('Y-m-d', $endDayTime);
//                $insert['update_time'] = $endDayTime;
                $this->create($insert);
            } else {
//                $insert['update_time'] = $endDayTime;
                $info->save($insert);
            }

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
        }
        return true;
    }

//
//    public function save_history($agent, $adddate)
//    {
//        $endDayTime = strtotime($adddate.' 23:59:59');
//        $insert = [
//            'agent_id' => $agent->id,
//            'user_nums' => User::where('agent_id', $agent->id)->whereTime('jointime', '<=', $endDayTime)->order('id desc')->count(),
//            'new_user_nums' => User::where('agent_id', $agent->id)->whereDay('jointime', $adddate)->order('id desc')->count(),
//            'active_user_nums' => User::where('agent_id', $agent->id)->whereDay('logintime', $adddate)->order('id desc')->count(),
//            'topup_nums' => OrderTopup::where('agent_id', $agent->id)->whereDay('pay_time', $adddate)->where('status', 'payed')->group('user_id')->order('id desc')->count(),
//            'topup_money' => OrderTopup::where('agent_id', $agent->id)->whereDay('pay_time', $adddate)->where('status', 'payed')->order('id desc')->sum('pay_price'),
//            'cash_nums' => OrderCash::where('agent_id', $agent->id)->whereDay('audit_time', $adddate)->where('status', 'in', ['pass','traning','traned'])->group('user_id')->order('id desc')->count(),
//            'cash_money' => OrderCash::where('agent_id', $agent->id)->whereDay('audit_time', $adddate)->where('status', 'in', ['pass','traning','traned'])->order('id desc')->sum('cash_price'),
//            'inc_money' => UserMoneyLog::where('agent_id', $agent->id)->whereDay('create_time', $adddate)->where('kind', 'money')->where('is_system', 1)->where('money', '>', 0)->order('id desc')->sum('money'),
//            'dec_money' => UserMoneyLog::where('agent_id', $agent->id)->whereDay('create_time', $adddate)->where('kind', 'money')->where('is_system', 1)->where('money', '<', 0)->order('id desc')->sum('money'),
//            'register_money' => UserMoneyLog::where('agent_id', $agent->id)->whereDay('create_time', $adddate)->where('kind', 'register')->order('id desc')->sum('money'),
//        ];
//        $insert['dec_money'] = $insert['dec_money'] * -1;
//        $insert['first_topup_nums'] = TopupStat::where('agent_id', $agent->id)->where('date', $adddate)->order('id desc')->value('first_nums') ?: 0;
//        $insert['topup_cash'] = bcsub($insert['topup_money'], $insert['cash_money'], 2);
//
//        $info = $this->where('agent_id', $agent->id)->whereDay('create_time', $adddate)->order('id desc')->find();
//        Db::startTrans();
//        try {
//            if (empty($info)) {
//                $insert['adddate'] = date('Y-m-d', $endDayTime);
////                $insert['adddate'] = $adddate;
//                $insert['create_time'] = strtotime($adddate);
//                $insert['update_time'] = $endDayTime;
//                $this->create($insert);
//            } else {
//                $insert['adddate'] = date('Y-m-d', $endDayTime);
//                $insert['update_time'] = $endDayTime;
//                $info->save($insert);
//            }
//
//            Db::commit();
//        } catch (Exception $e) {
//            Db::rollback();
//        }
//        return true;
//    }
}
