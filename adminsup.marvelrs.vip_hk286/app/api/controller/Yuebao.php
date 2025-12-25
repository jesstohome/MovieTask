<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\admin\model\Yuebao as Yuebaolist;
use app\admin\model\YuebaoOrder;
use app\common\model\User;
use fast\Random;
use think\facade\Db;

/**
 * 资金接口
 */
class Yuebao extends Api
{
    protected $noNeedLogin = [];
    protected $noNeedRight = '*';
    
    
    public function yuebaolist()
    {
        $data = Yuebaolist::order('num asc')->select();
        foreach($data as $k => $v){
            $data[$k]['max_money'] = number_format($v['max_money']);
            $data[$k]['min_money'] = number_format($v['min_money']);
        }
        $this->success('', $data);
    }
    
    public function yuebaoadd()
    {
        $userinfo = $this->auth->getUserInfo();
        $price = $this->request->param('nums/d');
        $pid = $this->request->param('pid/d');
        $yuebao = Yuebaolist::where('id',$pid)->find();
        if(!$yuebao){
            $this->error(__('Invalid parameters'));
        }
        if(empty($price) || $price <= 0){
            $this->error(__('Invalid parameters'));
        }
        if($price > $userinfo['money']){
            $this->error(__('Money done to topup'));
        }
        $data = [
            'pid' => $pid,
            'uid' => $userinfo['id'],
            'uname' => $userinfo['username'],
            'money' => $price,
            'lixi' => floor($price * $yuebao['bili'] / 100 *$yuebao['num']),
            'bili' => $yuebao['bili'],
            'num' => $yuebao['num'],
            'status' => 0,
            'jiesuan_time' => time() + 86400*$yuebao['num']
            ];
        $res = YuebaoOrder::create($data);
        User::money(0-$price, $userinfo['id'], 'yuebao in', 'yuebao', ['order_id'=>$res->id]);
        //  Db::name('user')->where('id', $this->auth->id)
        //                                 ->inc('yongjin', $v['price']*$v['number']*($yongjin_rate/100))
        //                                 ->update();
        $this->success(__('Operation completed'));
    }
    
    public function yuebaodata()
    {
        $userinfo = $this->auth->getUserInfo();
        $data['list'] = YuebaoOrder::where('uid',$userinfo['id'])->order('id desc')->select();
        $data['zong'] = YuebaoOrder::where('uid',$userinfo['id'])->where('status',0)->sum('money');
        $data['jinri'] = YuebaoOrder::where('uid',$userinfo['id'])->where('status',0)->sum('lixi');
        $data['leiji'] = YuebaoOrder::where('uid',$userinfo['id'])->where('status',1)->sum('lixi');
        $this->success('', $data);
    }
    
}
