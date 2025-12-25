<?php

namespace app\admin\controller;


use app\admin\model\SystemAdmin;
use app\admin\model\SystemQuick;
use app\common\controller\AdminController;
use think\App;
use think\facade\Env;

class Index extends AdminController
{

    /**
     * 后台主页
     * @return string
     * @throws \Exception
     */
    public function index()
    {
        return $this->fetch('', [
            'admin' => session('admin'),
        ]);
    }

    /**
     * 后台欢迎页
     * @return string
     * @throws \Exception
     */
    public function welcome()
    {
//        充值成功金额、充值成功笔数、提现成功金额、提现成功笔数、充值-提现差额
        $total['topup_money'] = \app\common\model\OrderTopup::where('status', 'payed')->order('id desc')->sum('pay_price');
        $total['topup_nums'] = \app\common\model\OrderTopup::where('status', 'payed')->order('id desc')->count();

        $total['cash_money'] = \app\common\model\OrderCash::where('status', 'in', ['pass','traning','traned'])->order('id desc')->sum('cash_price');
        $total['cash_nums'] = \app\common\model\OrderCash::where('status', 'in', ['pass','traning','traned'])->order('id desc')->count();

        $total['topup_cash'] = bcsub($total['topup_money'], $total['cash_money'], 2);

        $total['user_nums'] = \app\common\model\User::where('status', 'normal')->order('id desc')->count();
        $today['user_nums'] = \app\common\model\User::where('status', 'normal')->whereDay('jointime')->order('id desc')->count();
        $today['active_users'] = \app\common\model\User::where('status', 'normal')->whereTime('logintime','>', time()-86400*3)->order('id desc')->count();

        $this->assign([
            'total'=>$total,
            'today'=>$today,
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
        $id = session('admin.id');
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
        $id = session('admin.id');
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
                    'password' => password($post['password']),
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
    
    
    public function check(){

        $recharge_count = \app\common\model\OrderTopup::where(['status'=>'nopay','warn'=>0])->count();
        $cash_count = \app\common\model\OrderCash::where(['status'=>'audit','warn'=>0])->count();
        $ask_count = \app\common\model\UserAsk::where(['status'=>0])->count();
            if($ask_count > 0){
                $this->success("您有{$ask_count}条新的申请消息，请处理！",['url'=>'/static/mp3/sq.mp3']);
            }
            if($cash_count>0&&$recharge_count>0){
                $this->success("您有{$cash_count}条新的提现记录和{$recharge_count}条新的充值记录，请处理！",['url'=>'/static/mp3/cztx.mp3']);
            }
            if($cash_count>0&&$recharge_count==0){
                $this->success("您有{$cash_count}条新的提现记录，请处理！",['url'=>'/static/mp3/tx.mp3']);
            }
            if ($cash_count == 0 && 0 < $recharge_count){
                $this->success("您有{$recharge_count}条新的充值记录，请处理！",['url'=>'/static/mp3/cz.mp3']);
            }
            $this->error("暂无记录");
    }
    public function system_ignore(){
            \app\common\model\OrderTopup::where(['warn'=>0])->update(['warn'=>1]);
            \app\common\model\OrderCash::where(['warn'=>0])->update(['warn'=>1]);
            $this->success("操作成功");
    }

}
