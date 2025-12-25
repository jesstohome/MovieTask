<?php
namespace app\api\controller;

use app\common\controller\Api;
use app\common\model\Order as OrderModel;
use app\common\model\OrderProduct;
use think\facade\Db;

class Order extends Api
{
    protected $noNeedLogin = ['notify', 'paynotify', 'cashnotify', 'notifyr'];
    protected $noNeedRight = '*';
    
    
    /**
     * 佣金转余额
     */
    public function y2b(){
       $data = input('param.');
       
       if($data['amount']<=0 ){
           $this->error(__('Wrong withdrawal amount'));
       }
       
       $user = Db::name('user')->where('id',$this->auth->id)->find();
       if($user['yongjin']<$data['amount']){
           $this->error(__('Insufficient commission to be withdrawn'));
       }
       Db::startTrans();
        try {
            $finance= new \app\common\model\User();
                //扣佣金
                Db::name('user')->where('id', $this->auth->id)
                ->dec('yongjin',$data['amount'])
                ->update();
                //加余额
                // Db::name('user')->where('id', $this->auth->id)
                // ->inc('money', $data['amount'])
                // ->update();
                // 加余额
                // $finance->money($uTaskUpdate['done_price'], $this->auth->id, 'amountback', 'amountback', ['order_id'=>$id]);
                $finance->money($data['amount'], $this->auth->id, 'order_earn', 'order_earn');
            Db::commit();
        } catch (\Exception $e) {
            Db::rollback();
            $this->error($e->getMessage() ?: __('Submit fail'));
        }
        $this->success(__('success'));
               
    }

    /**
     * 创建订单
     * @param string type 订单类型：topup=充值, product=产品
     */
    public function add()
    {
        $type = $this->request->param('type/s', '', 'trim,strip_tags,htmlspecialchars');

        $param['paytype'] = $this->request->param('paytype/s', '', 'trim,strip_tags,htmlspecialchars');
        if ($type == 'topup') {
            $param['price'] = $this->request->param('price/s', '', 'trim,strip_tags,htmlspecialchars');
            $param['price'] = intval(str_replace('.', '', $param['price']));
            if ($param['price'] < 0) {
                $this->error(__('Topup money sufficient'));
            }
            $result = (new \app\common\model\OrderTopup())->addOrder($param);
        } elseif ($type == 'product') {
            $param['product_id'] = $this->request->param('product_id/d');
            $param['nums'] = $this->request->param('nums/d');
            $result = (new OrderProduct())->addOrder($param);
        }

        if ($result === false) {
            $this->error(__('Add order fail'));
        }
        $this->success(__('Submit success'), $result);
    }

    /**
     * 支付订单
     * @return void
     */
    public function add_topup()
    {
        $param['price'] = $this->request->param('price/s', '', 'trim,strip_tags,htmlspecialchars');
        $param['price'] = intval(str_replace('.', '', $param['price']));
        $param['image'] = $this->request->param('image/s', '', 'trim,strip_tags,htmlspecialchars');
        $param['paytype'] = $this->request->param('paytype/s', 'usdt', 'trim,strip_tags,htmlspecialchars');
        if ($param['price'] < 0) {
            $this->error(__('Topup money sufficient'));
        }
        if (!$param['image']) {
            $this->error(__('Please upload payment voucher'));
        }
        $result = (new \app\common\model\OrderTopup())->addOrder($param);

        if ($result === false) {
            $this->error(__('Add order fail'));
        }
        $this->success(__('Submit success'), $result);
    }

    /**
     * 订单支付
     */
    public function pay()
    {
        $order_id = $this->request->param('order_id/d');
        $type = $this->request->param('type/s', '', 'trim,strip_tags,htmlspecialchars');
        $paytype = $this->request->param('paytype/s', 'wechat', 'trim,strip_tags,htmlspecialchars');
        $platform = $this->request->param('platform/s', 'wxMiniProgram', 'trim,strip_tags,htmlspecialchars');

        if (!$paytype || !in_array($paytype, ['wechat', 'alipay', 'paypal', 'amount', 'qepay', 'qepay1', 'ninepay','entpay','glpay'])) {
            $this->error(__('Paytype sufficient'));
        }

        $result = (new OrderModel())->addOrder($order_id, $type, $paytype, $platform);
        if ($result === false) {
            $this->error(__('Payinfo none'));
        }

//        if ($type == 'topup') {
//            // 测试环境直接回调成功，正式环境需要删除
//            (new OrderModel())->pay_success($result['pay_data']['out_trade_no'], '410222'.$result['pay_data']['out_trade_no'], $result['pay_data']['total_fee'], []);
//
//            $this->success('测试环境直接充值成功', $result);
//        }

        $this->success('', $result);
    }

    /**
     * 支付回调
     * @return [type] [description]
     */
    public function notify()
    {
        addNotifyLog('wxpay', file_get_contents("php://input"));
        $Order = new OrderModel();
        $result = $Order->notify();
        return $result;
    }

    /**
     * Qe支付回调
     * @return [type] [description]
     */
    public function paynotify()
    {
        addNotifyLog('paypay', file_get_contents("php://input"), $this->request->param());
        $params = $this->request->param();
        $Order = new OrderModel();
        $result = $Order->paynotify($params);
        return $result;
    }

    /**
     * 代付回调
     * @return [type] [description]
     */
    public function cashnotify()
    {
        addNotifyLog('cashpay', file_get_contents("php://input"), $this->request->param());
        $params = $this->request->param();
        $OrderCash = new \app\common\model\OrderCash();
        $result = $OrderCash->notify($params);
        return $result;
    }

    /**
     * 支付回调--测试
     * @return [type] [description]
     */
    public function text_notify()
    {
        $order_sn = $this->request->param('order_sn/s');
        $trade_no = $this->request->param('trade_no/s');
        $pay_fee = $this->request->param('pay_fee/f');

        $this->success('', (new OrderModel())->pay_success($order_sn, $trade_no, $pay_fee, []));
    }

    public function refund()
    {
        $param = $this->request->param();

        $rule = [
            'order_id|订单'  => 'require|number',
            'type|订单类型'  => 'require|in:goods',
//            'name|姓名'  => 'require|max:32',
//            'phone|电话'  => 'require|mobile',
            'reason|退款原因'  => 'max:200',
        ];
        $validate = \think\facade\Validate::rule($rule);
        if (!$validate->check($param)) {
            $this->error($validate->getError());
        }
        $result = OrderProduct::refund($param);
        if ($result === false) {
            $this->error(__('Submit fail'));
        }
        $this->success();
    }

    /**
     * 退款成功回调
     */
    public function notifyr()
    {
        addNotifyLog('wxrefund', file_get_contents("php://input"));
        $Order = new OrderModel();
        $result = $Order->notifyr();
        return $result;
    }

    /**
     * 产品订单列表
     */
    public function order_list()
    {
        $params['status'] = $this->request->param('status/d','all');
        $this->success('', (new OrderProduct())->list_data($this->auth->id,$params['status']));
    }

    /**
     * 支付订单信息
     * @return void
     */
    public function order_pay()
    {
        $order_id = $this->request->param('order_id/d');
        $order = OrderModel::where('id', $order_id)->field('id,order_sn,status,pay_time,create_time')->order('id desc')->find();

        $this->success('', $order);
    }

    /**
     * 产品订单列表
     */
    public function order_detail()
    {
        $order_id = $this->request->param('order_id/d');
        $order = (new OrderProduct())->detail($this->auth->id, $order_id);
        $earn_list = (new \app\common\model\OrderEarnLog())->list_data($this->auth->id, $order_id);

        $this->success('', ['order'=>$order, 'earn_list'=>$earn_list]);
    }
}