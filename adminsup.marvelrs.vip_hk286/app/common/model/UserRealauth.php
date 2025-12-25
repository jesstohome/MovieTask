<?php

namespace app\common\model;

use app\exception\Exception;
use think\facade\Db;

/**
 * 用户实名认证
 */
class UserRealauth extends TimeModel
{
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    /**
     * 发起提现
     * @param $params
     * @return void
     */
    public function addRealauth($params)
    {
        $auth = \app\common\library\Auth::instance();

        $insert = [
            'user_id' => $auth->id,
            'agent_id' => $auth->agent_id,
            'name' => $params['name'],
            'idcard' => $params['idcard'],
            'front_image' => $params['front_image'],
            'back_image' => $params['back_image'],
            'status' => 'audit'
        ];
        $result = false;
        $info = $this->where('user_id', $auth->id)->order('id desc')->find();
        if ($info && $info->user_id == $auth->id) {
            $result = $info->save($insert);
        }
        if ($result === false) {
            $result = $this->create($insert);
        }
        return $result ? true : false;
    }

    /**
     * 实名认证详情
     */
    public function detail($user_id)
    {
        $info = $this->where('user_id', $user_id)->field('name,idcard,front_image,back_image,status')->order('id desc')->find();

        return $info;
    }


    /**
     * 审核
     * @return void
     */
    public function realauthAudit($id, $state, $reason, $admin_name=null)
    {
        $realauth = $this->find($id);
        // 订单不存在或已处理，直接返回
        if (empty($realauth) || $realauth->status != 'audit') return true;

        Db::startTrans();
        try {
            $status = $state == 'pass' ? 'pass' : 'reject';
            $realauth->status = $status;
            $realauth->audit_time = time();
            $realauth->admin_name = $admin_name;
            $realauth->reason = $reason;
            $realauth->save();

            if ($status == 'pass') {
                User::where('id', $realauth->user_id)->update([
                    'realauth' => 1,
                    'realname' => $realauth['name']
                ]);
            }

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception(__('Submit fail'));
        }
        return true;
    }

}
