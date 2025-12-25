<?php

namespace app\common\model;

/**
 * 用户银行卡
 */
class UserBankcard extends TimeModel
{
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    public function getAccountTextAttr($value, $data)
    {
        return $data['account'] ? '●●●● ●●●● ●●●● '.substr($data['account'], -4) : '';
    }

    /**
     * 用戶銀行卡列表
     */
    public function bankcardList($user_id)
    {
        // $banklist = $this->where('user_id', $user_id)->order('id desc')->column('id,user_id,name,bank,kind,bank_code,cpf,account,area_code,mobile,cityinfo,address', 'kind');
        $banklist = $this->where('user_id', $user_id)->order('id desc')->field('id,user_id,name,bank,kind,bank_code,cpf,account,area_code,mobile,cityinfo,address')->select();

        return  $banklist;
    }

    /**
     * 添加银行卡
     * @param $params
     * @return void
     */
    public function bankcardAdd($params)
    {
        $auth = \app\common\library\Auth::instance();

        $insert = [
            'user_id' => $auth->id,
            'agent_id' => $auth->agent_id,
            'kind' => $params['kind'],
            'name' => $params['name'],
            'bank_code' => $params['bank_code'],
            'bank' => $params['bank'],
            'cpf' => $params['cpf'],
            'account' => $params['account'],
            'area_code' => $params['area_code'] ?? null,
            'mobile' => $params['mobile'],
            'cityinfo' => $params['cityinfo'] ?? null,
            'address' => $params['address'] ?? null,
        ];
        $result = false;
        $info = $this->where('user_id', $auth->id)->where('kind', $params['kind'])->order('id desc')->find();
        if (!empty($params['id'])){
            $result = $this->where('user_id', $auth->id)
                ->where('kind', $params['kind'])
                ->where('id', $params['id'])
                ->update($insert);
            return $result ? true : false;
        }
        if ($info && $info->user_id == $auth->id) {
            $result = $info->save($insert);
        }
        if ($result === false) {
            $result = $this->create($insert);
        }
        return $result ? true : false;
    }

    /**
     * 银行卡详情
     */
    public function bankcardInfo($user_id, $kind)
    {
        $bankinfo = $this->where('user_id', $user_id)->where('kind', $kind)->field('id,user_id,name,bank,kind,bank_code,cpf,account,area_code,mobile,cityinfo,address')->order('id desc')->find();
        if (empty($bankinfo)) {
            return [];
        }
        return  $bankinfo;
    }
}
