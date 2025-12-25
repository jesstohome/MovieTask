<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\api\model\Pages;
use fast\Random;
use think\facade\Db;
use app\common\model\User;

/**
 * 首页接口.
 */
class Index extends Api
{
    protected $noNeedLogin = ['init', 'services', 'getAddress', 'getCustomerService','yuebaojiesuan'];
    protected $noNeedRight = '*';

    /**
     * 程序 初始化
     * @return [type] [description]
     */
    public function init()
    {
        $data = sysconfig('amount');

        $other = [
            'service_desc' => sysconfig('site', 'service_desc')
        ];

        $this->success('', array($data, $other));
    }

    /**
     * 获取首页广告信息
     */
    public function index_advs()
    {
       
        $data['banner'] = (new \app\api\model\Banner())->list_data('index_top');
        $commission = $this->auth->commission1 + $this->auth->commission2 + $this->auth->commission3;
        $data['commission'] = [
            'money'=>$this->auth->money, // 当前余额
            'total_earn'=> bcadd($this->auth->order_earn, $commission),  // 佣金收益
            'mine_earn'=>$this->auth->order_earn, // 个人佣金
            'group_earn'=>bcadd($commission, 0),  // 团队佣金
        ];
//        $notices = \app\common\model\UserMoneyLog::with(['user'])->where('kind', 'in', ['recom','order_earn','commission1','commission2','commission3'])
//            ->field('id,user_id,money,create_time')->whereDay('create_time')->limit(10)->select()->each(function ($row) {
//                $row->nickname = substr($row->nickname, 0, 2).'***'.substr($row->nickname, -4);
//            })->toArray();
//        $needNums = 10 - count($notices);
//        if ($needNums > 0) {
            $lastTime = time() - 1000;
            $addressNames = explode("\n", sysconfig('order', 'address_names'));
            for ($i=0; $i < 20; $i++) {
                $lastTime += rand(30, 100);
                $notices[] = [
                    'id' => 0,
                    'avatar' => "",
                    'money' => rand(300,40000),
//                    'nickname' => $addressNames[rand(0, count($addressNames) - 1)],
                    'nickname' => random_int(10, 99) .'***' . random_int(100, 999),
                    'user_id' => 0,
                    'create_time' => date('Y-m-d H:i:s', $lastTime)
                ];
            }
            $notices1 = array_column($notices, 'money');
            array_multisort($notices1, SORT_DESC, $notices);
//        }
        $data['notice'] = $notices;
        $data['level_info'] = Db::name('user_level')->where('level', $this->auth->level)->field('id,icon,image,title,min_amount,earn_rate,order_num,level')->find();
        $data['user_level'] = Db::name('user_level')->where('delete_time', NULL)->field('id,icon,image,title,min_amount,earn_rate,order_num,level')->select();
        $data['hot_product'] = Db::name('product')->order('sort desc')->field('id,title,image,price,description')->limit(6)->select();

        $userSort = [];
        for ($i = 0; $i < 3; $i++) {
            if ($i == 0){
                $money = random_int(35000, 40000);
            }elseif ($i == 1){
                $money = random_int(30000, 35000);
            }elseif ($i == 2){
                $money = random_int(25000, 30000);
            }
            $userSort[] = [
                'username' => random_int(10, 99) .'***' . random_int(100, 999),
                'money' => $money,
            ];
        }
        $data['user_sort'] = $userSort;
        
        $lang = request()->header('lang');
        $data['gundong'] = Pages::where('kind', 7)->where('lang', $lang ?: 'en')->where('status', 'normal')->value('title');

        $this->success('', $data);
    }

    /**
     * 客服列表
     * @return voidk
     */
    public function services()
    {
        $services = \app\admin\model\common\Services::where('status', 1)->withoutField('create_time,update_time,delete_time')->order('sort desc, id desc')->select();

        $this->success('', $services);
    }

    // 滚动假数据
    public function getData()
    {
        $type = $this->request->param('type/s');
        $typeText = [
            'topup' => __('successful recharge'),
            'cash' => __('Withdrawal success'),
            'earn' => __('receive commission')
        ];
        $data = [];
        for ($i = 1; $i <= 20; $i++) {
            $data[] = [
                'mobile' => random_int(100, 999) .'***' . random_int(100, 999),
                'type' => !empty($type) ? $typeText[$type] : $typeText[array_rand($typeText,1)],
                'amount' => random_int(30, 9999),
            ];
        }
        $this->success('', $data);
    }
    // 获取钱包地址
    public function getAddress()
    {
        $data = Db::name('system_config')->where('id',129)->find();
        
        $this->success('', $data['value']);
    }
    // 获取钱包地址
    public function getbankinfo()
    {
        $data['bank_name'] = Db::name('system_config')->where('id',115)->value('value');
        $data['account_name'] = Db::name('system_config')->where('id',116)->value('value');
        $data['bank_account'] = Db::name('system_config')->where('id',117)->value('value');
        //var_dump($data);exit;
        $this->success('', $data);
    }
    // 获取客服链接
    public function getCustomerService()
    {
        $data = Db::name('system_config')->where('id',107)->find();
        $srt = str_replace('amp;','',$data['value']);
        $this->success('', $srt);
    }
    // 余额宝结算
    public function yuebaojiesuan()
    {
        $data = Db::name('yuebao_order')->where('status',0)->where('jiesuan_time','<',time())->limit(20)->select();
        foreach($data as $key => $value){
            Db::name('yuebao_order')->where('id',$value['id'])->update(['status'=>1]);
            User::money($value['money'] + $value['lixi'], $value['uid'], 'yuebao out', 'yuebao', ['order_id'=>$value['id']]);
        }
        $this->success('');
    }
}
