<?php

namespace app\agent\controller;


use app\agent\model\SystemAdmin;
use app\agent\model\SystemQuick;
use app\common\controller\AgentController;
use think\App;
use think\facade\Env;

class Index extends AgentController
{

    /**
     * 后台主页
     * @return string
     * @throws \Exception
     */
    public function index()
    {
        return $this->fetch('', [
            'admin' => session('agent'),
        ]);
    }

    /**
     * 后台欢迎页
     * @return string
     * @throws \Exception
     */
    public function welcome()
    {
        $agent_id = session('agent.id');
        $today_user_nums = \app\common\model\User::where('agent_id', $agent_id)->where('status', 'normal')->whereDay('jointime')->order('id desc')->count();
        $today_login_nums = \app\common\model\User::where('agent_id', $agent_id)->where('status', 'normal')->whereDay('logintime')->order('id desc')->count();
        $today_topup_amount = \app\common\model\OrderTopup::where('agent_id', $agent_id)->where('status', 'payed')->whereDay('create_time')->order('id desc')->sum('pay_price');
        $today_cash_amount = \app\common\model\OrderCash::where('agent_id', $agent_id)->where('status', 'in', ['pass','traning','traned'])->whereDay('create_time')->order('id desc')->sum('cash_price');
        $total_user_nums = \app\common\model\User::where('agent_id', $agent_id)->where('status', 'normal')->order('id desc')->count();
        $total_topup_amount = \app\common\model\OrderTopup::where('agent_id', $agent_id)->where('status', 'payed')->order('id desc')->sum('pay_price');
        $total_cash_amount = \app\common\model\OrderCash::where('agent_id', $agent_id)->where('status', 'in', ['pass','traning','traned'])->order('id desc')->sum('cash_price');
        $total_order_nums = \app\common\model\OrderProduct::where('agent_id', $agent_id)->where('status', '>', 0)->order('id desc')->count();
        $total_order_prices = \app\common\model\OrderProduct::where('agent_id', $agent_id)->where('status', '>', 0)->order('id desc')->sum('order_price');

        $this->assign('today_user_nums', $today_user_nums);
        $this->assign('today_login_nums', $today_login_nums);
        $this->assign('today_topup_amount', $today_topup_amount);
        $this->assign('today_cash_amount', $today_cash_amount);
        $this->assign('total_user_nums', $total_user_nums);
        $this->assign('total_topup_amount', $total_topup_amount);
        $this->assign('total_cash_amount', $total_cash_amount);
        $this->assign('total_order_nums', $total_order_nums);
        $this->assign('total_order_prices', $total_order_prices);

        $quicks = SystemQuick::field('id,title,icon,href')
            ->where(['status' => 1])
            ->order('sort', 'desc')
            ->limit(8)
            ->select();
        $this->assign('quicks', $quicks);
        $this->assign([
            'recomno' => session('agent.invite_code'),
            //'recomurl' => config('api.appurl').'#/pages/login/register?recomno='.session('agent.invite_code'),
            'recomurl' => 'https://www.marvelrs.com/#/pages/login/register?invite_code='.session('agent.invite_code')
        ]);
        return $this->fetch();
    }

    /**
     * 修改管理员信息
     * @return string
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function editAdmin()
    {
        $id = session('agent.id');
        $row = (new SystemAdmin())
            ->withoutField('password')
            ->find($id);
        empty($row) && $this->error('用户信息不存在');
        if ($this->request->isPost()) {
            $post = $this->request->post();
            $this->isDemo && $this->error('演示环境下不允许修改');
            $rule = [];
            $this->validate($post, $rule);
            try {
                $save = $row
                    ->allowField(['head_img', 'phone', 'remark', 'update_time'])
                    ->save($post);
            } catch (\Exception $e) {
                $this->error('保存失败');
            }
            $save ? $this->success('保存成功') : $this->error('保存失败');
        }
        $this->assign('row', $row);
        return $this->fetch();
    }

    /**
     * 修改密码
     * @return string
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function editPassword()
    {
        $id = session('agent.id');
        $row = (new SystemAdmin())
            ->withoutField('password')
            ->find($id);
        if (!$row) {
            $this->error('用户信息不存在');
        }
        if ($this->request->isPost()) {
            $post = $this->request->post();
            $this->isDemo && $this->error('演示环境下不允许修改');
            $rule = [
                'password|登录密码'       => 'require',
                'password_again|确认密码' => 'require',
            ];
            $this->validate($post, $rule);
            if ($post['password'] != $post['password_again']) {
                $this->error('两次密码输入不一致');
            }

            try {
                $save = $row->save([
                    'password' => password($post['password'], 'partner_'),
                ]);
            } catch (\Exception $e) {
                $this->error('保存失败');
            }
            if ($save) {
                $this->success('保存成功');
            } else {
                $this->error('保存失败');
            }
        }
        $this->assign('row', $row);
        return $this->fetch();
    }

}
