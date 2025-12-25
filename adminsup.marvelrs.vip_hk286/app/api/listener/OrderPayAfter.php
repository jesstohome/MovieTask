<?php 
namespace app\api\listener;

use app\common\model\User;

/**
 * 订单支付后
 */
class OrderPayAfter
{
    public function handle($order=null)
    {
        $auth = \app\common\library\Auth::instance();

        // 暂时用不到
        if ($auth->level == 0) {
            // 若用户不是VIP会员，当支付完成第一笔后，自动成为VIP1
            User::where('id', $auth->id)->update(['level'=>1]);
            if ($auth->user_pid) {
                $pUser = User::find($auth->user_pid);
                if (!empty($pUser)) {
                    $pUser->recom_nums += 1;
                    $pUser->save();

                    $recomEarn = sysconfig('amount', 'recom_earn');
                    $doubleEarnNums = sysconfig('amount', 'double_earn_nums');
                    if ($recomEarn > 0 && $doubleEarnNums > 0 && $pUser->recom_nums > 0 && ($pUser->recom_nums % $doubleEarnNums) == 0) {
                        $recomEarn = bcmul($recomEarn, 2, 2);
                    }

                    User::money($recomEarn, $auth->user_pid, 'Recom friend get earn', 'recom', ['order_id'=>$auth->id]);
                }
            }
        }

        // 邀请人的分佣
        if (!isset($pUser) && $auth->user_pid) {
            $pUser = User::find($auth->user_pid);
        }
        // 没有邀请人，则不需要发放佣金
        if (empty($pUser)) return;

        $commissionRate1 = sysconfig('amount', 'commission_rate1');
        if ($commissionRate1 && $commissionRate1 > 0) {
            $commissionEarn1 = $order->pay_price * $commissionRate1 / 100;
            User::money($commissionEarn1, $pUser->id, 'Commission Award1', 'recom', ['order_id'=>$order->id, 'order_user_id'=>$order->user_id]);
        }

        // 第二级邀请人
        $ppUser = User::find($pUser->user_pid);
        // 没有邀请人，则不需要发放佣金
        if (empty($ppUser)) return;

        $commissionRate2 = sysconfig('amount', 'commission_rate2');
        if ($commissionRate2 && $commissionRate2 > 0) {
            $commissionEarn2 = $order->pay_price * $commissionRate2 / 100;
            User::money($commissionEarn2, $ppUser->id, 'Commission Award2', 'recom', ['order_id'=>$order->id, 'order_user_id'=>$order->user_id, 'user_pid'=>$pUser->id]);
        }

        // 第三级邀请人
        $pppUser = User::find($ppUser->user_pid);
        // 没有邀请人，则不需要发放佣金
        if (empty($pppUser)) return;

        $commissionRate3 = sysconfig('amount', 'commission_rate3');
        if ($commissionRate3 && $commissionRate3 > 0) {
            $commissionEarn3 = $order->pay_price * $commissionRate3 / 100;
            User::money($commissionEarn3, $pppUser->id, 'Commission Award3', 'recom', ['order_id'=>$order->id, 'order_user_id'=>$order->user_id, 'user_pid'=>$pUser->id, 'user_ppid'=>$ppUser->id]);
        }
    }

}