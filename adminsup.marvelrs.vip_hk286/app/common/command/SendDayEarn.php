<?php

// +----------------------------------------------------------------------
// | EasyAdmin
// +----------------------------------------------------------------------
// | PHP交流群: 763822524
// +----------------------------------------------------------------------
// | 开源协议  https://mit-license.org 
// +----------------------------------------------------------------------
// | github开源项目：https://github.com/zhongshaofa/EasyAdmin
// +----------------------------------------------------------------------

namespace app\common\command;

use app\common\model\OrderEarnLog;
use app\common\model\OrderProduct;
use think\console\Command;
use think\console\Input;
use think\console\input\Option;
use think\console\Output;

class SendDayEarn extends Command
{

    protected function configure()
    {
        $this->setName('send_day_earn')
            ->setDescription('发放每日收益');
    }

    protected function execute(Input $input, Output $output)
    {
        $output->writeln("========开始发放每日收益：========" . date('Y-m-d H:i:s'));

        $todayDate = date('Y-m-d');
        // 先将今日之前未领取的收益设置为 已过期 状态
        OrderEarnLog::where('status', 0)->where('adddate', '<', $todayDate)->update(['status'=>2]);

        $OrderEarnLog = new OrderEarnLog();
        $page = 1;
        while ($page < 200) {
            // 正在运行 订单列表
            $orderProductList = OrderProduct::where('status', 1)->field('id,user_pid,user_id,agent_id,order_sn,start_date,end_date,total_days,settle_type,month_earn,run_days,day_earn,total_earn,taked_earn,status,unsettle_earn,total_settle_earn,settle_status')->order('id asc')->page($page, 10)->select();
            if ($orderProductList->isEmpty()) {
                break;
            }

            foreach ($orderProductList as $orderProduct) {
                $OrderEarnLog->sendEarn($orderProduct);
            }

            $page++;
            usleep(1000);
        }


        $output->writeln("========每日收益发放完成：========" . date('Y-m-d H:i:s'));
    }

}