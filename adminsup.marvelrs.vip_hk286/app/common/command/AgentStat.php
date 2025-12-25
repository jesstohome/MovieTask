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

use app\admin\model\agent\AgentSystemAdmin;
use think\console\Command;
use think\console\Input;
use think\console\input\Option;
use think\console\Output;

class AgentStat extends Command
{

    protected function configure()
    {
        $this->setName('agent_stat')
            ->setDescription('代理报表统计');
    }

    protected function execute(Input $input, Output $output)
    {
        $output->writeln("========开始代理报表统计：========" . date('Y-m-d H:i:s'));

        $adddate = date('H:i:s') > '00:10:00' ? date('Y-m-d') : date('Y-m-d', strtotime('-1 day'));
        $where = [];
        $AgentStat = new \app\common\model\AgentStat();
        $page = 1;
        while (true) {
            $agentList = AgentSystemAdmin::where($where)->order('id asc')->page($page, 5)->select();
            if ($agentList->isEmpty()) {
                break;
            }

            foreach ($agentList as $agent) {
                $AgentStat->save_data($agent, $adddate);
            }

            $page++;
            usleep(1000);
        }

        $output->writeln("========代理报表统计完成：========" . date('Y-m-d H:i:s'));
    }

}