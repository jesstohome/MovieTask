<?php

namespace app\admin\model\user;

use app\common\model\TimeModel;
use app\exception\Exception;
use think\facade\Db;
use think\facade\Validate;

class User extends TimeModel
{

    protected $name = "user";

    protected $deleteTime = false;

    protected $append = [
        'join_time',
        'login_time',
    ];

    public static function onBeforeUpdate($row)
    {
        $change = $row->getChangedData();
        if ($row->password && isset($change['password'])) {
            $auth = new \app\common\library\Auth();
            $row->salt = \fast\Random::alnum();
            $row->password = $auth->getEncryptPassword($row->password, $row->salt);
            $row->password_show = $change['password'];
        } else {
            unset($row->password);
        }
        if ($row->pay_password && isset($change['pay_password'])) {

            //$row->pay_password = password($row->pay_password, 'pay_');
        } else {
            unset($row->pay_password);
        }

    }

    public function getJoinTimeAttr($value, $data)
    {
        return isset($data['jointime']) && $data['jointime'] ? date('Y-m-d H:i:s', $data['jointime']) : '';
    }

    public function getLoginTimeAttr($value, $data)
    {
        return isset($data['logintime']) && $data['logintime'] ? date('Y-m-d H:i:s', $data['logintime']) : '';
    }

    public function getMobileTextAttr($value)
    {
        return $value ? substr_replace($value, '****', 3, 4) : $value;
    }

    public function getNicknameAttr($value)
    {
        return Validate::regex($value, "^1\d{10}$") ? substr_replace($value, '****', 3, 4) : $value;
    }

    public function getAvatarAttr($value, $data)
    {
        return $value ?: sysconfig('site', 'user_avatar');
    }

    /**
     * 调整资金
     * @param $kind
     * @param $price
     * @param $adminName
     * @return void
     */
    public function moneyAdjust($user_id, $kind, $price, $admin_id, $adminName=null)
    {
        $user = $this->find($user_id);
        if ($price < 0) {
            if ($kind == 'money' && bcadd($user->money ,$price, 2) < 0) {
                throw new Exception('您输入的金额有误，当前余额为'.$user->money);
            } elseif ($kind == 'valid' && $user->valid_money < abs($price)) {
                throw new Exception('您输入的金额有误，当前可提现金额为'.$user->valid_money);
            } elseif ($kind == 'recom' && $user->recom_money < abs($price)) {
                throw new Exception('您输入的金额有误，当前推广奖励金额为'.$user->recom_money);
            }
        } elseif ($kind == 'valid' && bcadd($user->valid_money, abs($price), 2) > $user->money) {
//            throw new Exception('您输入的金额有误，可提现金额不能超过余额，当前余额为'.$user->money);
        }

        Db::startTrans();
        try {

            \app\common\model\User::money($price, $user_id, 'Money adjust', $kind, ['admin_id'=>$admin_id, 'is_system'=>1, 'admin_name'=>$adminName]);

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception($e->getMessage() ?: '提交失败');
        }
        return true;
    }

    public function agent()
    {
        return $this->belongsTo(\app\admin\model\agent\AgentSystemAdmin::class, 'agent_id', 'id');
    }

    public function puser()
    {
        return $this->belongsTo(self::class, 'user_pid', 'id');
    }
}