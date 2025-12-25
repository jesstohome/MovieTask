<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\api\model\Product as ProductModel;
use app\api\service\ProductOrder;
use app\common\model\OrderProduct;
use app\common\model\UserAsk;
use think\facade\Db;

/**
 * Token接口.
 */
class Product extends Api
{
    protected $noNeedLogin = [];
    protected $noNeedRight = '*';

    /**
     * 产品列表
     * @return void
     */
    public function index()
    {

        $this->success('', (new ProductModel())->list_data());
    }

    /**
     * 抢单页面信息
     */
    public function order_index()
    {
        $data['level_info'] = \app\api\model\UserLevel::where('level', $this->auth->level)->field('id,icon,image,title,min_amount,earn_rate,order_num,level')->find();
        $nextlevel = \app\api\model\UserLevel::where('level', $this->auth->level+1)->field('id,icon,image,title,min_amount,earn_rate,order_num,level')->find();
        if($nextlevel){
            $data['level_info']['min_amount'] = $nextlevel['min_amount'];
        }
        $commission = $this->auth->commission1 + $this->auth->commission2 + $this->auth->commission3;
        $data['commission'] = [
            'money'=>number_format(round($this->auth->money)),   // 用户余额
            'total_earn'=> round(bcadd($this->auth->order_earn, $commission, 2)), // 佣金收益
            //'mine_earn'=>round($this->auth->order_earn), // 个人佣金
            'mine_earn'=>round($this->auth->yongjin), // 个人佣金
            'group_earn'=>round(bcadd($commission, 0, 2)) // 团队佣金
        ];
        
        // 今日佣金
        $todayEarn = round(\app\common\model\UserMoneyLog::where('user_id', $this->auth->id)
                                ->where('kind', 'in', ['order_earn','commission1','commission2','commission3'])
                                //->whereDay('create_time')
                                ->whereTime('create_time', 'today')
                                ->sum('money'));
        // 财务金额
        $orderPrice = 0; // \app\common\model\OrderProduct::where('user_id', $this->auth->id)->where('status', 1)
                         //                           ->order('id desc')->sum('order_price');
        // 已完成订单
        $finishOrders = \app\admin\model\task\TaskOrder::where('user_id', $this->auth->id)->where('status', 2)->whereTime('create_time', 'today')->count();
        // 昨日佣金
        $yesterdayEarn = $data['level_info']['order_num'] - $finishOrders;
        if($yesterdayEarn<0){
            $yesterdayEarn = 0;
        }
        $querenask = UserAsk::where('user_id',$this->auth->id)->where('status',1)->where('type',2)->where('number', '<',$data['level_info']['order_num'])->order('id','desc')->find();
        if($this->auth->ask_status == 1){
            if(!$querenask){
                $yesterdayEarn = 0;
                $finishOrders = 0;
            }else{
               $yesterdayEarn = $data['level_info']['order_num'] - $querenask['number'];
               $finishOrders = $querenask['number'];
            }
        }
        //$finishOrder = Db::table('ea_task_user_task')->where('user_id', $this->auth->id)->where('status', 3)->whereNull('delete_time')->count();
        $data['orderinfo'] = [
            'yesterday_earn' => $yesterdayEarn,  // 未完成的订单
            'today_earn' => $todayEarn,  // 今日佣金
            'freeze_money' => $orderPrice,  // 财务金额
            'finish_order_nums' => $finishOrders, // 已完成订单
            'finishOrder' => $finishOrders
        ];

        $orderNotices = json_decode(sysconfig('order', 'order_notice'), true);
        $lang = request()->header('lang');
        // var_dump($lang);die;
        // $lang = $lang == 'zh' ? 'en' : $lang;
        $orderNotice[] = [
            'id' => $lang,
            'desc' => isset($orderNotices[$lang]) && $orderNotices[$lang] ? $orderNotices[$lang] : $orderNotices['en']
        ];

        $data['notice'] = $orderNotice;
        $data['order_desc'] = '';

        $this->success('', $data);
    }


    public function task_index(){
        $tasknum = Db::table('ea_task_user_task')->where('user_id',$this->auth->id)->where('status','<>',1)->whereNull('delete_time')->count();
        $doneTask = Db::table('ea_task_user_task')->where('user_id',$this->auth->id)->where('status',3)->whereNull('delete_time')->count();
        $principal = Db::table('ea_task_order')->where('user_id',$this->auth->id)->where('status',2)->sum('price');
        $user  = Db::name('user')->where('id',$this->auth->id)->find();
        $data = [
            'balance'=>$this->auth->money,
            'earn'=>$this->auth->order_earn,
            'task_num'=>$tasknum,
            'done_task'=>$doneTask,
            'principal'=>$principal,
            'yongjin' => $user['yongjin'],
            'zongyongjin' => $user['zongyj']
        ];
        $this->success('', $data);

    }


    /**
     * 抢单
     */
    public function get_order()
    {
        $ProductOrder = new ProductOrder();

        if (date('H:i') < sysconfig('order', 'start_order_time') || date('H:i') > sysconfig('order', 'end_order_time')) {
            $this->error(__('The current time of order scrambling cannot be:').sysconfig('order', 'start_order_time').'~'.sysconfig('order', 'end_order_time'));
        }

        try {
            $order = $ProductOrder->getOrder();

        } catch (\Exception $e) {

            $this->error($e->getMessage() ?: __('Grab a single failure'));
        }
        if ($order === false) {
            $this->error($ProductOrder->getError());
        }

        $addressSources = explode("\n", sysconfig('order', 'address_sources'));
        $addressNames = explode("\n", sysconfig('order', 'address_names'));
        $addressPhones = explode("\n", sysconfig('order', 'address_phones'));
        $addressAddress = explode("\n", sysconfig('order', 'address_address'));

        $address = [
            'platform' => $addressSources[rand(0, count($addressSources) - 1)],
            'name' => $addressNames[rand(0, count($addressNames) - 1)],
            'mobile' => $addressPhones[rand(0, count($addressPhones) - 1)],
            'address' => $addressAddress[rand(0, count($addressAddress) - 1)],
        ];
        $this->success('', ['order'=>$order, 'address'=>$address]);
    }

    /**
     * 提交订单
     * @return void
     */
    public function submit_order()
    {
        $order_id = $this->request->param('order_id/d');

        $ProductOrder = new ProductOrder();
        try {
            $order = $ProductOrder->finishOrder($this->auth->id, $order_id);

        } catch (\Exception $e) {

            $this->error($e->getMessage() ?: __('Grab a single failure'));
        }
        if ($order === false) {
            $this->error($ProductOrder->getError());
        }
        $this->success();
    }

    /**
     * 订单列表
     */
    public function order_list()
    {
        $state = $this->request->param('state/s', 'all', 'trim,strip_tags,htmlspecialchars');
        $date = $this->request->param('date/s', '', 'trim,strip_tags,htmlspecialchars');

        $this->success('', (new OrderProduct())->list_data($this->auth->id, $state, $date));
    }
}
