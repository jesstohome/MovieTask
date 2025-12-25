<?php

namespace app\admin\model\agent;

use app\common\model\TimeModel;
use think\Exception;

class AgentSystemAdmin extends TimeModel
{

    protected $name = "agent_system_admin";

    protected $deleteTime = "delete_time";

    public static function onBeforeInsert($row)
    {
        if ($row->invite_code) {
            if (strlen($row->invite_code) != config('agent.invite_code_length')) {
                throw new Exception('请输入'.config('agent.invite_code_length').'位的邀请码');
            }
            $count = self::where('invite_code', $row->invite_code)->order('id desc')->count();
            if ($count) {
                throw new Exception('您输入的邀请码已存在');
            }
        } else {
            $row->invite_code = self::getInviteCode();
        }
        if (!$row->invite_code) {
            throw new Exception('邀请码不能为空');
        }
    }

    public function getPhoneTextAttr($value, $data)
    {
        return $data['phone'] ? substr_replace($data['phone'], '***', 3, 4) : $data['phone'];
    }

    public function getAuthList()
    {
        $list = (new AgentSystemAuth())
            ->where('status', 1)
            ->column('title', 'id');
        return $list;
    }

    // 生成邀请码
    public static function getInviteCode()
    {
        $invite_code = \think\helper\Str::random(config('agent.invite_code_length'), 2, '0123465789');
        $count = self::where('invite_code', $invite_code)->order('id desc')->count();
        if ($count) {
            return self::getInviteCode();
        }
        return $invite_code;
    }

}