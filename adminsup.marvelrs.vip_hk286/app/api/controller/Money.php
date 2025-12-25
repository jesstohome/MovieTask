<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\OrderTopup;
use app\common\model\OrderCash;
use app\common\model\UserMoneyLog;
use fast\Random;
use think\facade\Db;

/**
 * 资金接口
 */
class Money extends Api
{
    protected $noNeedLogin = [];
    protected $noNeedRight = '*';

    /**
     * 各个头部数据
     * @return void
     */
    public function moneyinfo()
    {
//        用户余额、个人佣金、邀请人数、邀请收益、团队人数、今日合计佣金
        $group_nums = \app\api\model\UserRecomLog::where('user_pid|user_ppid|user_pppid', $this->auth->id)->order('id desc')->count();
        $today_earn = \app\common\model\UserMoneyLog::where('user_id', $this->auth->id)
                                ->where('kind', 'in', ['commission1','commission2','commission3'])->order('id desc')->sum('money');
        $recom_nums = \app\api\model\UserRecomLog::where('user_pid', $this->auth->id)->order('id desc')->count();
        if ($this->auth->recom_nums != $recom_nums) {
            $user = $this->auth->getUser();
            $user->recom_nums = $recom_nums;
            $user->save();
        }
        $data = [
            'money' => $this->auth->money,
            'mine_earn' => $this->auth->order_earn,
            'recom_nums' => $recom_nums,
            'recom_money' => $this->auth->recom_money,
            'group_nums' => $group_nums,
            'today_earn' => $today_earn
        ];

        $this->success('', $data);
    }

    /**
     * 用戶銀行卡列表
     * @return void
     */
    public function bankcard()
    {

        $this->success('', (new \app\common\model\UserBankcard())->bankcardList($this->auth->id));
    }

    /**
     * 添加用户银行卡
     */
        public function add_bankcard()
    {
        $userinfo = $this->auth->getUserInfo();
//        $param['id'] = $this->request->param('id/d');
        $param['name'] = $this->request->param('name/s', '', 'trim,strip_tags,htmlspecialchars');
        $param['bank_code'] = $this->request->param('bank_code/s', '', 'trim,strip_tags,htmlspecialchars');
        $param['kind'] = $this->request->param('kind/s', 'bank', 'trim,strip_tags,htmlspecialchars');
        $param['bank'] = $this->request->param('bank/s', '', 'trim,strip_tags,htmlspecialchars');
        $param['cpf'] = $this->request->param('cpf/s', '', 'trim,strip_tags,htmlspecialchars');
        $param['account'] = $this->request->param('account/s', '', 'trim,strip_tags,htmlspecialchars');
        $param['address'] = $this->request->param('address/s', '', 'trim,strip_tags,htmlspecialchars');
        $param['area_code'] = $this->request->param('area_code/s', '', 'trim,strip_tags,htmlspecialchars');
        $param['mobile'] = $this->request->param('mobile/s', '', 'trim,strip_tags,htmlspecialchars');
        $param['id'] = $this->request->param('id/s', '', 'trim,strip_tags,htmlspecialchars');
        $pay_password = $this->request->param('password/s', '', 'trim,strip_tags,htmlspecialchars');
        $ret = $this->auth->verifychangepwd($pay_password, $userinfo['pay_password']);
        if (!$ret) {
            $this->error($this->auth->getError());
        }
        
        $rule = [
            'kind|'.__('Account type')  => 'require',
            'bank|'.__('Bank name')  => 'requireIf:kind,bank',
            'name|'.__('Reanname')  => 'requireIf:kind,bank',
            //'account|'.__('Bank account number')  => 'require',
            //'area_code|'.__('Mobile phone area code')  => 'requireIf:kind,bank',
            'mobile|'.__('Mobile phone no')  => 'requireIf:kind,bank',
        ];
        $validate = \think\facade\Validate::rule($rule);
        if (!$validate->check($param)) {
            $this->error($validate->getError());
        }

        $this->success(__('Submit success'), (new \app\common\model\UserBankcard())->bankcardAdd($param));
    }

    /**
     * 银行卡信息
     * @return void
     */
    public function bankcard_info()
    {
        $kind = $this->request->param('kind/s', 'bank', 'trim,strip_tags,htmlspecialchars');

        $this->success('', (new \app\common\model\UserBankcard())->bankcardInfo($this->auth->id, $kind));
    }

    /**
     * 银行卡信息
     * @return void
     */
    public function bankcard_data()
    {
        $bankinfo = (new \app\common\model\UserBankcard())->bankcardInfo($this->auth->id,'bank');

        $this->success('', ['bankinfo'=>$bankinfo, 'banklist'=>config('pay.mxgbanks')]);
    }

    /**
     * 提现数据
     * @return void
     */
    public function withdraw_data()
    {
        $banklist = \app\common\model\UserBankcard::where('user_id', $this->auth->id)->order('id desc')->column('id,name,kind,bank,account,mobile', 'kind');
//        $bankinfo = empty($bankinfo) ? [] : $bankinfo->append(['account_text'])->hidden(['account'])->toArray();
        $freeNums = OrderCash::where('user_id', $this->auth->id)->where('status', '<>', 'reject')->where('is_free', 1)->count();
        $withdrawData = [
            'userinfo' => [
                'money' => $this->auth->money,
                'valid_money' => $this->auth->valid_money
            ],
            'banklist' => $banklist,
            'fee_num' => sysconfig('amount', 'cash_free_num') > $freeNums ? sysconfig('amount', 'cash_free_num') - $freeNums : 0,
            'cash_fee' => sysconfig('amount', 'cash_fee'),
        ];

//        if ($this->auth->id == 120002) {
//            print_r($withdrawData);exit();
//        }

        $this->success('', $withdrawData);
    }

    /**
     * 发起提现
     * @return [type] [description]
     */
      public function withdraw()
    {
        $userinfo = $this->auth->getUserInfo();
        $price = $this->request->param('price/d');
        $kind = $this->request->param('kind/s', 'bank', 'trim,strip_tags,htmlspecialchars');
        $pay_password = $this->request->param('pay_password/s', '', 'trim,strip_tags,htmlspecialchars');
        
        if (!$pay_password) {
            $this->error(__('Invalid parameters'));
        }
        $ret = $this->auth->verifychangepwd($pay_password, $userinfo['pay_password']);
        if (!$ret) {
            $this->error($this->auth->getError());
            // $this->error(__('Invalid parameters'));
        }
        
        //判断是否充值成功过
//        $hasRecharge = Db::name('order_topup')->where('user_id', $this->auth->id)->where('status','payed')->count();
//        if($hasRecharge<1){
//            $this->error(__('The minimum withdrawal balance is 55R$'));
//        }
        if ($price < 0) {
            $this->error(__('Withdraw abnormal'));
        } elseif ($price < sysconfig('amount', 'min_cash_amount')) {
            $this->error(__('The minimum withdrawal amount is').' '.sysconfig('amount', 'min_cash_amount'));
        } elseif ( $price > $this->auth->money) {
            $this->error(__('Withdraw not sufficient'));
        }
        // 检测该用户是否允许提现
        if ($this->auth->cash_num < 1){
          $this->error($this->auth->cash_hint);
        }
        
        if (!$this->auth->mobile) {
            $this->error(__('Please bind the mobile phone number'));
        }

        $this->success(__('Submit success'), (new OrderCash())->addOrder(['price'=>$price, 'kind'=>$kind]));
    }
//     public function withdraw()
//     {
//         $price = $this->request->param('price/d');
//         $kind = $this->request->param('kind/s', 'bxpay', 'trim,strip_tags,htmlspecialchars');
//         $pix = $this->request->param('pix/s', '', 'trim,strip_tags,htmlspecialchars');
//         $bank_code = $this->request->param('bank_code/s', '', 'trim,strip_tags,htmlspecialchars');
//         $name = $this->request->param('name/s', '', 'trim,strip_tags,htmlspecialchars');
//         $pay_password = $this->request->param('pay_password/s', '', 'trim,strip_tags,htmlspecialchars');
//         if ($price < 0) {
//             $this->error(__('Withdraw abnormal'));
//         } elseif ($price < sysconfig('amount', 'min_cash_amount')) {
//             $this->error(__('The minimum withdrawal amount is').' '.sysconfig('amount', 'min_cash_amount'));
//         } elseif ($price > $this->auth->money) { // $price > $this->auth->valid_money ||
//             $this->error(__('Withdraw not sufficient'));
//         }
//         if (empty($pix)) {
//             $this->error(__('Pix cannot be empty'));
//         }
//         if (empty($pix) || empty($name) || empty($bank_code)) {
// //            $this->error(__('Pix cannot be empty'));
//             $this->error(__('Invalid parameters'));
//         }
// //        if (password($pay_password, 'pay_') != $this->auth->pay_password) {
// //            $this->error(__('Password is incorrect'));
// //        }

//         $this->success('', (new OrderCash())->addOrder(['price'=>$price, 'kind'=>$kind, 'pix'=>$pix, 'name'=>$name, 'bank_code'=>$bank_code]));
//     }

    /**
     * 充值数据
     */
    public function topup_data()
    {
        $topupData = [
            'amount_list' => explode(',', sysconfig('amount', 'topup_amount_list')),
            'mchinfo' => [
                'kind' => __('Bank card'),
                'bank' => sysconfig('amount', 'bank_name'),
                'name' => sysconfig('amount', 'account_name'),
                'account' => sysconfig('amount', 'bank_account')
            ],
            'pay_desc' => '',
            'paylist' => config('pay.paylist'),
        ];

        $this->success('', $topupData);
    }

    /**
     * 充值记录
     */
    public function topup_order()
    {
        $page = $this->request->param('page/d',1);
        $this->success('', ((new OrderTopup())->list_data($this->auth->id, $page)));
    }

    /**
     * 提现记录
     */
    public function cash_order()
    {
        $page = $this->request->param('page/d',1);
        $this->success('', ((new OrderCash())->list_data($this->auth->id, $page)));
    }

    /**
     * 资金明细
     */
    public function money_log()
    {
        $kind = $this->request->param('kind/s', '', 'trim,strip_tags,htmlspecialchars');

        $this->success('', (new UserMoneyLog())->list_data($this->auth->id, $kind));
    }

    /**
     * 签到
     * @return void
     */
    public function sign()
    {

        $this->success('', (new \app\api\model\UserSign())->addSign());
    }

    /**
     * 领取每日收益
     * @return void
     */
    public function take_earn()
    {
        $order_id = $this->request->param('order_id/d');

        $this->success('', (new \app\common\model\OrderEarnLog())->takeEarn($order_id));
    }

    /**
     * 获取日常收益数据  --弃用
     */
    public function day_earn()
    {
        //  topup=充值,wk=挖矿收入,recom=推广收入,game=游戏收入,sign=签到,valid=可提现,cash=提现,cashback=提现返还
        $dayRecomEarn = UserMoneyLog::where('user_id', $this->auth->id)->where('kind', 'recom')->whereDay('create_time')->order('id desc')->sum('money');
        $dayEarn = UserMoneyLog::where('user_id', $this->auth->id)->where('kind', 'in', ['wk', 'recom', 'game', 'sign'])->whereDay('create_time')->order('id desc')->sum('money');
        $wkDayEarn = \app\common\model\OrderEarnLog::where('user_id', $this->auth->id)->where('adddate', date('Y-m-d'))->order('id desc')->sum('money');
        $earnData = [
            'day_recom_earn' => $dayRecomEarn,
            'day_earn' => $dayEarn,
            'recom_earn' => sysconfig('amount', 'recom_earn'),
            'double_earn_nums' => sysconfig('amount', 'double_earn_nums'),
            'wk_day_earn' => $wkDayEarn,
        ];
        $earnData['total_recom_earn'] = $earnData['recom_earn'] * ($earnData['double_earn_nums'] + 1);
        $this->success('', $earnData);
    }

    /**
     * 邀请数据 -- 弃用
     */
    public function recom_data()
    {
        $rUser = \app\common\model\User::where('recom_nums', '>', 0)->where('status', 'normal')->orderRaw("rand()")->find();
        $recomNums = \app\common\model\User::where('user_pid', $rUser->id)->where('level', '>', 0)->where('status', 'normal')->order('id desc')->count();
        $topNotice = [
            'nickname' => $rUser->username,
            'recomNums' => $recomNums,
            'recomMoney' => $rUser->recom_money
        ];
        $recomConfig = [
            'recom_earn' => sysconfig('amount', 'recom_earn'),
            'double_earn_nums' => sysconfig('amount', 'double_earn_nums'),
        ];
        $recomConfig['total_recom_earn'] = $recomConfig['recom_earn'] * ($recomConfig['double_earn_nums'] + 1);
        $recomData = [
            'top_notice' => $topNotice,
            'recom_data' => $recomConfig,
            'recomno' => $this->auth->recomno,
            'recomurl' => request()->domain().'/h5/index.html#/pages/login/register?recomno='.$this->auth->recomno
        ];
        $this->success('', $recomData);
    }

    /**
     * 邀请列表
     */
    public function recom_list()
    {

        $this->success('', (new \app\api\model\UserRecomLog())->list_data($this->auth->id));
    }

    /**
     * 领取邀请奖励
     * @return void
     */
    public function take_award()
    {
        $recom_id = $this->request->param('recom_id/d');

        $this->success('', (new \app\api\model\UserRecomLog())->takeAward($this->auth->id, $recom_id));
    }

    /**
     * 团队数据
     */
//    public function group_data()
//    {
//        $kind = $this->request->param('kind/s', '', 'trim,strip_tags,htmlspecialchars');
//
//        $Group = new \app\api\service\Group();
//        $datas = $Group->groupData($kind);
//
//        $this->success('', $datas);
//    }

    /**
     * 团队数据
     */
    public function group_data()
    {
        $kind = $this->request->param('kind/s', '', 'trim,strip_tags,htmlspecialchars');

        $Group = new \app\api\service\Group();
        $datas = $Group->group_data_new();

        $this->success('', $datas);
    }
    
        
    // 核对支付密码
    public function verify_password()
    {
        $userinfo = $this->auth->getUserInfo();
        $pay_password = $this->request->param('pay_password/s', '', 'trim,strip_tags,htmlspecialchars');
        
        if (!$pay_password) {
            $this->error(__('Invalid parameters'));
        }
        $ret = $this->auth->verifychangepwd($pay_password, $userinfo['pay_password']);
        if ($ret) {
            $this->success(__('Successful'));
        } else {
            $this->error($this->auth->getError());
        }
        
    }
    
}
