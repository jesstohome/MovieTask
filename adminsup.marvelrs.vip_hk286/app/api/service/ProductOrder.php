<?php
/**
 * 订单服务
 */

namespace app\api\service;

use app\api\model\Product;
use app\api\model\UserLevel;
use app\common\model\OrderProduct;
use app\common\model\OrderEarn;
use think\App;
use think\facade\Db;
use think\Exception;


class ProductOrder
{
    // 错误信息
    protected $error = null;

    public function __construct()
    {


    }

    /**
     * 抢单
     * @return void
     */
    public function getOrder()
    {
        $auth = \app\common\library\Auth::instance();

        $userLevel = UserLevel::getLevel();
        if ($auth->money < $userLevel->min_amount) {
            $this->setError(__('Your current balance is insufficient'));
            return false;
        }
        $orderProduct = OrderProduct::where('user_id', $auth->id)->where('status', 0)->order('id desc')->find();
        if ($orderProduct) {
            return $orderProduct;
        }

        $todayCount = OrderProduct::where('user_id', $auth->id)->whereDay('create_time')->order('id desc')->count();
        if ($todayCount >= $userLevel->order_num) {
            $this->setError(__('Order snatching times are not enough'), [$userLevel->order_num, $todayCount]);
            return false;
        }
        // 查看今日是否有完成任务
        $task_id = 0;
        $lastOrder = OrderProduct::where('user_id', $auth->id)->whereDay('create_time')->order('id desc')->find();
        if (!empty($lastOrder)) {
            if ($lastOrder->task_status == 1) {
                $this->setError(__('You have finished the task today'));
                return false;
            } else {
                $task_id = $lastOrder->task_id;
            }
        } else {
            $lastOrder = OrderProduct::where('user_id', $auth->id)->order('id desc')->find();
            if (empty($lastOrder)) {
                $task_id = 1;
            } else {
                $task_id = $lastOrder->task_status == 1 ? ($lastOrder->task_id + 1) : $lastOrder->task_id;
            }
        }
        //  匹配商品价格 和 余额有关
        $minPrice = bcmul($auth->money, sysconfig('order', 'amount_order_min'), 2) / 100;
        $maxPrice = bcmul($auth->money, sysconfig('order', 'amount_order_max'), 2) / 100;
        $product = Product::whereBetween('price', [$minPrice, $maxPrice])
                            ->where('status', 1)->orderRaw("rand()")->find(); // where('level', $auth->level)->
        if (empty($product)) {
            $this->setError(__('This order purchase failed'));
            return false;
        }
        $nums = 1;
        $total_earn = bcmul($product->price, $userLevel->earn_rate, 4);
        $insert = [
            'user_pid' => $auth->user_pid,
            'agent_id' => $auth->agent_id,
            'user_id' => $auth->id,
            'order_sn' => 'PO'.date('YmdHis').rand(1000, 9999),
            'order_price' => bcmul($product->price, $nums, 2),
            'level' => $auth->level,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'product_image' => $product->image,
            'product_price' => $product->price,
            'product_description' => $product->description,
            'nums' => $nums,
            'total_earn' => bcdiv($total_earn, 100, 2),
            'task_id' => $task_id
        ];
        Db::startTrans();
        try {
            $order = OrderProduct::create($insert);
            if ($order === false) {
                $this->setError(__('This order purchase failed'));
                return false;
            }

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception($e->getMessage());
        }
        return $order;
    }

    /**
     * 订单完成
     * @return void
     */
    public function finishOrder($user_id, $order_id)
    {
        $orderProduct = OrderProduct::find($order_id);
        if (empty($orderProduct) || $orderProduct->user_id != $user_id || $orderProduct->status != 0) {
            $this->setError(__('The order you selected does not exist'));
        }
        $auth = \app\common\library\Auth::instance();
        if ($auth->money < $orderProduct->order_price) {
            $this->setError(__('Your current balance is insufficient'));
        }

        Db::startTrans();
        try {
            $orderProduct->pay_price = $orderProduct->order_price;
            $orderProduct->paytype = 'amount';
            $orderProduct->pay_time = time();
            $orderProduct->status = 2; // 0=未完成，2=已完成（1=进行中，财务管理 弃用）
            $orderProduct->save();

            // 扣除余额
            \app\common\model\User::money(bcsub(0, $orderProduct->pay_price, 2), $auth->id, 'Finish order', 'consume', ['order_id'=>$orderProduct->id]);

            // 添加收益数据
            (new OrderEarn())->addEarn($orderProduct);

            // 返还本金
            \app\common\model\User::money($orderProduct->order_price, $auth->id, 'Return the principal', 'amountback', ['order_id'=>$orderProduct->id]);

            // 发放收益
            (new OrderEarn())->sendEarn($orderProduct);

            // 检查任务完成状态  若完成则余额可提现
            $this->checkTask($auth, $orderProduct);

            if (is_null($auth->valid_time)) {
                // 邀请变为有效邀请
                \app\api\model\UserRecomLog::validUser($auth->id);
            }

            Db::commit();
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception($e->getMessage());
        }
        return true;
    }

    /**
     * 检查任务完成状态  若完成则余额可提现
     * @return void
     */
    public function checkTask($auth, $orderProduct)
    {
        $userLevel = UserLevel::getLevel();
        $orderNums = OrderProduct::where('user_id', $auth->id)->where('task_id', $orderProduct->task_id)
                                    ->where('status', 2)->where('settle_status', 0)->order('id desc')->count();
        if ($orderNums >= $userLevel->order_num) {
            // 任务完成  设置可提现余额
            OrderProduct::where('user_id', $auth->id)->where('task_id', $orderProduct->task_id)
                ->where('status', 2)->where('settle_status', 0)->order('id desc')->update(['settle_status'=>10, 'task_status'=>1, 'task_finish_time'=>time()]);
            OrderEarn::where('user_id', $auth->id)->where('task_id', $orderProduct->task_id)->where('status', 0)->order('id desc')->update(['status'=>2, 'finish_time'=>time()]);

            // 1、计算订单总金额
            $totalOrderPrice = OrderProduct::where('user_id', $auth->id)->where('task_id', $orderProduct->task_id)
                                            ->where('status', 2)->where('settle_status', 10)
                                            ->order('id desc')->sum('order_price');
            // 2、计算总收益
            $totalOrderEarn = OrderEarn::where('user_id', $auth->id)->where('task_id', $orderProduct->task_id)
                                        ->where('status', 2)->order('id desc')->sum('order_earn');

            // 添加可提现金额
            \app\common\model\User::money(bcadd($totalOrderPrice, $totalOrderEarn, 2), $auth->id, 'Send withdraw money', 'valid', ['task_id'=>$orderProduct->task_id]);

            // 检查是否达到升级标准
            \app\common\model\User::updateLevel($auth->id, 0);
        }
    }

    public function setError($error)
    {
        $this->error = $error;
    }

    public function getError()
    {
        return $this->error;
    }
}
