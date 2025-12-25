<?php

namespace app\common\model;

use app\exception\Exception;
use fast\Random;
use think\facade\Db;

/**
 * 提现订单
 */
class OrderCash extends TimeModel
{

    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    public function getKindTextAttr($value, $data)
    {
        $kindList = ['bank'=>lang("Bank card"), 'erc'=>'ERC-20', 'trc'=>'TRC-20'];
        return $kindList[$data['kind']] ?? __('Is not set');
    }

    public function getStatusTextAttr($value, $data)
    {
        $statusList = ['audit'=>__("audit"), 'pass'=>__("audit"), 'reject'=>__("reject"),'traning'=>__("traning"),'traned'=>__("traned")];
        return $statusList[$data['status']] ?? __('Is not set');
    }

    /**
     * 提现列表
     * @param $user_id
     * @return void
     */
    public function list_data($user_id, $page)
    {
        $list = $this->where('user_id', $user_id)->field('id,user_pid,user_id,order_sn,cash_price,get_price,cash_fee,kind,trade_no,name,bank,account,mobile,status,audit_time,reason,create_time')->order('id desc')->paginate(['list_rows' => 10, 'page' => $page])->each(function($item, $key){
                $item->cash_price = number_format($item->cash_price);
            });
        if (!$list->isEmpty()){
//            $list->append(['kind_text']);
            $list->append(['status_text']);
        }
        return $list;
    }

    /**
     * 发起提现
     * @param $params
     * @return void
     */
    public function addOrder($params)
    {
        $auth = \app\common\library\Auth::instance();

        $userBankcard = UserBankcard::where('user_id', $auth->id)->where('kind', $params['kind'])->order('id desc')->find();
        if (empty($userBankcard)) {
            throw new Exception(__('To bind card'));
        }
        // 周六周日不能提现
//        if (date('w') == 0 || date('w') == 6) {
//            throw new Exception(__('Withdraw time is monday to friday'));
//        }
//        // 每天提现的次数和提现的时间
//        if (sysconfig('amount', 'every_cash_time')) {
//            $everyCashTime = explode('-', sysconfig('amount', 'every_cash_time'));
//            if (isset($everyCashTime[0]) && $everyCashTime[0] && isset($everyCashTime[1]) && $everyCashTime[1]) {
//                $nowClock = date('H:i');
//                if ($nowClock < $everyCashTime[0] || $nowClock > $everyCashTime[1]) {
//                    throw new Exception(__('Withdraw time everyday').sysconfig('amount', 'every_cash_time'));
//                }
//            }
//        }

        if (sysconfig('amount', 'cash_fee') >= 100 || sysconfig('amount', 'cash_fee') < 0) {
            throw new Exception(__('Withdraw setting sufficient'));
        }
        $lastCash = $this->where('user_id', $auth->id)->where('status', 'audit')->order('id desc')->find();
        if ($lastCash && $lastCash->agent_status != 'reject') {
            throw new Exception(__('You has one cash order'));
        }

        $todayCashNums = $this->where('user_id', $auth->id)->whereDay('create_time')->order('id desc')->count();
        if ($todayCashNums >= sysconfig('amount', 'every_cash_nums')) {
            throw new Exception(str_replace(['{every_cash_nums}', '{today_cash_nums}'], [sysconfig('amount', 'every_cash_nums'), $todayCashNums], __('Every withdraw nums')));
        }

        $is_free = 0;
        $freeNums = $this->where('user_id', $auth->id)->where('status', '<>', 'reject')->where('is_free', 1)->count();
        if ($freeNums < sysconfig('amount', 'cash_free_num')) {
            $is_free = 1;
            $cash_fee = 0;
        } else {
            // 计算提现手续费
//            $cash_fee = $params['price'] * sysconfig('amount', 'cash_fee') / 100;
            $cash_fee = sysconfig('amount', 'cash_fee');
        }
        // 生成提现订单号
        $order_sn = 'WT'.date('ymdHis').Random::numeric();
        $insert = [
            'user_id' => $auth->id,
            'user_pid' => $auth->user_pid,
            'agent_id' => $auth->agent_id,
            'order_sn' => $order_sn,
            'cash_price' => $params['price'],
            'get_price' => bcsub($params['price'], $cash_fee, 2),
            'cash_fee' => $cash_fee,
//            'paytype' => 'bankcard',
            'name' => $userBankcard['name'],
            'kind' => $userBankcard->kind,
            'bank_code' => $userBankcard->bank_code,
            'bank' => $userBankcard->bank,
            'cpf' => $userBankcard->cpf,
            'account' => $userBankcard->account,
            'mobile' => $userBankcard->mobile,
            'cityinfo' => $userBankcard->cityinfo,
            'address' => $userBankcard->address,
            'is_free' => $is_free,
        ];
        Db::startTrans();
        try {
            $orderCash = $this->create($insert);
            if ($orderCash === false) {
                throw new Exception(__('Submit fail'));
            }
            User::money(0-$params['price'], $auth->id, 'Cash apply', 'cash', ['order_id'=>$orderCash->id]);

            // 提现次数-1
            User::where('id', $auth->id)->dec('cash_num',1)->update();

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception(__('Submit fail'));
        }
        return true;
    }
//     public function addOrder($params)
//     {
//         $auth = \app\common\library\Auth::instance();

// //        $userBankcard = UserBankcard::where('user_id', $auth->id)->where('kind', $params['kind'])->order('id desc')->find();
// //        if (empty($userBankcard)) {
// //            throw new \app\exception\Exception(__('To bind card'));
// //        }
//         // 周六周日不能提现
// //        if (date('w') == 0 || date('w') == 6) {
// //            throw new \app\exception\Exception(__('Withdraw time is monday to friday'));
// //        }
// //        // 每天提现的次数和提现的时间
//         if (sysconfig('amount', 'every_cash_time')) {
//             $everyCashTime = explode('-', sysconfig('amount', 'every_cash_time'));
//             if (isset($everyCashTime[0]) && $everyCashTime[0] && isset($everyCashTime[1]) && $everyCashTime[1]) {
//                 $nowClock = date('H:i');
//                 if ($nowClock < $everyCashTime[0] || $nowClock > $everyCashTime[1]) {
// //                    throw new \app\exception\Exception(__('Withdraw time everyday').sysconfig('amount', 'every_cash_time'));
//                 }
//             }
//         }

//         if (sysconfig('amount', 'cash_fee') >= 100 || sysconfig('amount', 'cash_fee') < 0) {
//             throw new \app\exception\Exception(__('Withdraw setting sufficient'));
//         }
//         $lastCash = $this->where('user_id', $auth->id)->where('status', 'audit')->order('id desc')->find();
//         if ($lastCash && $lastCash->agent_status != 'reject') {
//             throw new \app\exception\Exception(__('You has one cash order'));
//         }

//         $todayCashNums = $this->where('user_id', $auth->id)->whereDay('create_time')->order('id desc')->count();
//         if ($todayCashNums >= sysconfig('amount', 'every_cash_nums')) {
// //            throw new \app\exception\Exception(str_replace(['{every_cash_nums}', '{today_cash_nums}'], [sysconfig('amount', 'every_cash_nums'), $todayCashNums], __('Every withdraw nums')));
//         }

//         $is_free = 0;
//         $freeNums = $this->where('user_id', $auth->id)->where('status', '<>', 'reject')->where('is_free', 1)->count();
//         if ($freeNums < sysconfig('amount', 'cash_free_num')) {
//             $is_free = 1;
//             $cash_fee = 0;
//         } else {
//             // 计算提现手续费
//             $cash_fee = $params['price'] * sysconfig('amount', 'cash_fee') / 100;
//         }

//         // 生成提现订单号
//         $order_sn = 'WT'.date('ymdHis').Random::numeric();
//         $insert = [
//             'user_id' => $auth->id,
//             'user_pid' => $auth->user_pid,
//             'agent_id' => $auth->agent_id,
//             'order_sn' => $order_sn,
//             'cash_price' => $params['price'],
//             'get_price' => bcsub($params['price'], $cash_fee, 2),
//             'cash_fee' => $cash_fee,
//             'account' => $params['pix'],
//             'name' => $params['name'] ?? null,
//             'bank_code' => $params['bank_code'] ?? null,
// //            'paytype' => 'bankcard',
// //            'name' => $userBankcard['name'],
// //            'kind' => $userBankcard->kind,
// //            'bank_code' => $userBankcard->bank_code,
// //            'bank' => $userBankcard->bank,
// //            'cpf' => $userBankcard->cpf,
// //            'account' => $userBankcard->account,
// //            'mobile' => $userBankcard->mobile,
// //            'cityinfo' => $userBankcard->cityinfo,
// //            'address' => $userBankcard->address,
//             'is_free' => $is_free,
//         ];
//         Db::startTrans();
//         try {
//             $orderCash = $this->create($insert);
//             if ($orderCash === false) {
//                 throw new \app\exception\Exception(__('Submit fail').'1');
//             }
//             User::money(0-$params['price'], $auth->id, 'Cash apply', 'cash', ['order_id'=>$orderCash->id]);

//             Db::commit();
//         } catch (Exception $e) {
//             Db::rollback();
//             throw new \app\exception\Exception(__('Submit fail').':'.$e->getMessage());
//         }
//         return true;
//     }

    /**
     * 提现审核
     * @return void
     */
    public function cashAgentAudit($order_id, $state, $reason, $agentName=null)
    {
        $orderCash = $this->find($order_id);
        // 订单不存在或已处理，直接返回
        if (empty($orderCash) || $orderCash->agent_status != 'audit' || $orderCash->status != 'audit') return;

        Db::startTrans();
        try {
            $status = $state == 'pass' ? 'pass' : 'reject';
            $orderCash->agent_status = $status;
            $orderCash->agent_audit_time = time();
            $orderCash->agent_name = $agentName ?? null;
            $orderCash->agent_reason = $reason;
            $orderCash->save();

            if ($status == 'pass') {
                // 审核通过，开始转账 trade_no  QE和SEP

            } else {
                User::money($orderCash->cash_price, $orderCash->user_id, 'Cash reject money back', 'cashback', ['order_id'=>$orderCash->id]);
            }

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception(__('Submit fail'));
        }
        return true;
    }

    /**
     * 提现审核
     * @return void
     */
    public function cashAudit($order_id, $state, $reason, $extend=[])
    {
        // if ($state == 'pass' && (!isset($extend['trans_type']) || !in_array($extend['trans_type'], ['qe', 'sep']))) {
        //     throw new Exception('请选择正确的代付方式');
        // }

        $orderCash = $this->find($order_id);
        // 订单不存在或已处理，直接返回
        if (empty($orderCash) || ($orderCash->status != 'audit' && $orderCash->trans_status != 'fail')) {
            throw new Exception('订单不存在或已处理');
        }

        Db::startTrans();
        try {
            $status = $state == 'pass' ? 'pass' : 'reject';
            $orderCash->status = $status;
            $orderCash->audit_time = time();
            $orderCash->admin_name = $extend['admin_name'] ?? null;
            $orderCash->reason = $reason;
            if ($state == 'pass' && isset($extend['trans_type']) && $extend['trans_type']) {
                $orderCash->trans_type = $extend['trans_type'];
            }
            $orderCash->save();

            if ($status == 'pass') {
                if (isset($extend['trans_type']) && in_array($extend['trans_type'], ['qe', 'sep','entpay','glpay'])) {
                    // 审核通过，开始转账 trade_no  QE和SEP
                    if ($extend['trans_type'] == 'qe') {
                        $pay = new \app\common\service\PayQeService('', 'cash');
                        $result = $pay->withdraw($orderCash);
                        if ($result !== true) {
                            $this->setError($result ?: '代付提交失败');
                            return false;
                        }
                    }else if ($extend['trans_type'] == 'entpay') {
                        $pay = new \app\common\service\PayEntService('', 'cash');
                        $result = $pay->withdraw($orderCash);
                        if ($result !== true) {
                            $this->setError($result ?: '代付提交失败');
                            return false;
                        }
                    }else if ($extend['trans_type'] == 'glpay') {
                        $pay = new \app\common\service\PayGlService('', 'cash');
                        $result = $pay->withdraw($orderCash);
                        if ($result !== true) {
                            $this->setError($result ?: '代付提交失败');
                            return false;
                        }
                    } else {
                        $pay = new \app\common\service\PayBxService('', 'cash');
                        $result = $pay->withdraw($orderCash);
                        if ($result !== true) {
                            $this->setError($result ?: '代付提交失败');
                            return false;
                        }
                    }
                    $orderCash->status = 'traning';
                    $orderCash->trans_status = 'ing';
                    $orderCash->save();
                } else {
                    // 统计提现金额
                    User::where('id', $orderCash->user_id)->inc('cash_money', $orderCash->cash_price)->update();
                }
            } else {
                User::money($orderCash->cash_price, $orderCash->user_id, 'Cash reject money back', 'cashback', ['order_id'=>$orderCash->id]);
            }

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new \Exception(__('提交失败'));
        }
        return true;
    }

    /**
     * 代付回调
     * @param $params
     * @return void
     */
    public function notify($params = [])
    {
        $paytype = $params['paytype'];

        if ($paytype == 'qepay') {
            $pay = new \app\common\service\PayQeService('', 'cash');
            if ($pay->validateCashSignByKey($params) === true) {
                if ($params['tradeResult'] == 1 || $params['tradeResult'] == 2) { // 代付成功 代付失败
                    $ret = $this->cash_success($params['merTransferId'], $params['tradeNo'], $params['tradeResult'] == 1 ? 'success' : 'fail', $params);
                    return $ret === true ? 'success' : 'fail';
                } else { // 代付中
                    return 'success';
                }
            }
        } elseif ($paytype == 'bxpay') {
            if ($params['status'] != 0) {
                return 'fail';
            }

            $pay = new \app\common\service\PayBxService('', 'cash');

            $notifyData = $params['data'];
            if ($pay->validateCashSignByKey($notifyData) === true) {
                if ($notifyData['transferStatus'] == 2 || $notifyData['transferStatus'] == 3) { // 代付成功 代付失败
                    $ret = $this->cash_success($notifyData['orderId'], null, $notifyData['transferStatus'] == 2 ? 'success' : 'fail', $params);
                    return $ret === true ? 'success' : 'fail';
                } elseif ($notifyData['transferStatus'] == 1) { // 代付中
                    return 'success';
                }
            }
        } elseif ($paytype == 'entpay') {

            $pay = new \app\common\service\PayEntService('', 'cash');
            if ($pay->validateCashSignByKey($params) === true) {
                if ($params['status'] == 2) { // 代付成功 代付失败
                    $ret = $this->cash_success($params['order_sn'], $params['pt_order_sn'], $params['status'] == 2 ? 'success' : 'fail', $params);
                    return $ret === true ? 'success' : 'fail';
                } else{ // 代付中
                    return 'success';
                }
            }
        } elseif ($paytype == 'glpay') {
            $pay = new \app\common\service\PayGlService();
            if ($params['status'] == "SUCCESS") { // 代付成功 代付失败
                $ret = $this->cash_success($params['mer_order_no'], $params['order_no'], $params['status'] == 'SUCCESS' ? 'success' : 'fail', $params);
                return $ret === true ? 'success' : 'fail';
            } else { // 代付中
                return 'success';
            }
        }

        return 'fail';
    }


    public function cash_success($order_sn, $trade_no, $state, $data=[])
    {
        $orderCash = $this->where('order_sn', $order_sn)->order('id desc')->find();
        if (empty($orderCash) || $orderCash->status != 'traning' || $orderCash->trans_status != 'ing') {
            return false;
        }
        $orderCash->trade_no = $trade_no;
        $orderCash->status = 'traned';
        $orderCash->trans_status = $state == 'success' ? 'success' : 'fail';
        $orderCash->trans_time = time();
        $orderCash->save();

        if ($orderCash->status == 'traned' && $orderCash->trans_status == 'success') {
            // 统计提现金额
            User::where('id', $orderCash->user_id)->inc('cash_money', $orderCash->cash_price)->update();
        }

        return true;
    }
}
