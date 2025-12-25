<?php
// +----------------------------------------------------------------------
// | 控制台配置
// +----------------------------------------------------------------------
return [
    // 指令定义
    'commands' => [
        'curd'      => 'app\common\command\Curd',
        'node'      => 'app\common\command\Node',
        'OssStatic' => 'app\common\command\OssStatic',
        'send_day_earn' => 'app\common\command\SendDayEarn',
        'agent_stat' => 'app\common\command\AgentStat',
    ],

];
