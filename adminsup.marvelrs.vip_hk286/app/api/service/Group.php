<?php
/**
 * 团队
 */

namespace app\api\service;

use app\api\model\UserRecomLog;
use app\common\model\OrderProduct;
use app\common\model\OrderEarn;
use app\common\model\UserMoneyLog;
use app\common\model\User;
use think\App;
use think\facade\Db;
use think\Exception;


class Group
{
    // 错误信息
    protected $error = null;

    public function __construct()
    {


    }

    /**
     * 团队数据
     * @param $kind
     * @return void
     */
    public function groupData($kind)
    {
        $auth = \app\common\library\Auth::instance();

        $wherePrice = $whereEarn = $whereNum = [];
        switch ($kind) {
//            case 'today':
            case 'yesterday':
                $starttime = strtotime(date('Y-m-d'));
                $wherePrice[] = ['finish_time', '>=', $starttime];
                $whereEarn[] = ['create_time', '>=', $starttime];
                $whereNum[] = ['create_time', '>=', $starttime];
                break;
//            case 'yesterday':
            case 'today':
                $starttime = strtotime(date('Y-m-d', strtotime('-1 day')));
                $endtime = strtotime(date('Y-m-d'));
                $wherePrice[] = ['finish_time', 'between', [$starttime, $endtime]];
                $whereEarn[] = ['create_time', 'between', [$starttime, $endtime]];
                $whereNum[] = ['create_time', 'between', [$starttime, $endtime]];
                break;
            case 'week':
                $starttime = strtotime(date('Y-m-d', strtotime('this week')));
                $wherePrice[] = ['finish_time', '>=', $starttime];
                $whereEarn[] = ['create_time', '>=', $starttime];
                $whereNum[] = ['create_time', '>=', $starttime];
                break;
        }

        $finishOrderPrice1 = OrderEarn::where('user_pid', $auth->id)->where('status', 2)
                                ->where($wherePrice)->order('id desc')->sum('order_price');
        $groupEarn1 = UserMoneyLog::where('user_id', $auth->id)
            ->where('kind', 'commission1')
            ->where($whereEarn)
            ->order('id desc')
            ->sum('money');
        $groupNums1 = OrderEarn::where('user_pid', $auth->id)->where($whereNum)->order('id desc')->group('user_id')->count();
        $datas[] = [
            'earn_rate' => sysconfig('amount', 'commission_rate1'),
            'order_money' => $finishOrderPrice1,
            'group_earn' => $groupEarn1,
            'group_nums' => $groupNums1,
        ];

        $finishOrderPrice2 = OrderEarn::where('user_ppid', $auth->id)->where('status', 2)
            ->where($wherePrice)->order('id desc')->sum('order_price');
        $groupEarn2 = UserMoneyLog::where('user_id', $auth->id)
            ->where('kind', 'commission2')
            ->where($whereEarn)
            ->order('id desc')
            ->sum('money');
        $groupNums2 = OrderEarn::where('user_ppid', $auth->id)->where($whereNum)->order('id desc')->group('user_id')->count();
        $datas[] = [
            'earn_rate' => sysconfig('amount', 'commission_rate2'),
            'order_money' => $finishOrderPrice2,
            'group_earn' => $groupEarn2,
            'group_nums' => $groupNums2,
        ];

        $finishOrderPrice3 = OrderEarn::where('user_pppid', $auth->id)->where('status', 2)
            ->where($wherePrice)->order('id desc')->sum('order_price');
        $groupEarn3 = UserMoneyLog::where('user_id', $auth->id)
            ->where('kind', 'commission3')
            ->where($whereEarn)
            ->order('id desc')
            ->sum('money');
        $groupNums3 = OrderEarn::where('user_pppid', $auth->id)->where($whereNum)->order('id desc')->group('user_id')->count();
        $datas[] = [
            'earn_rate' => sysconfig('amount', 'commission_rate3'),
            'order_money' => $finishOrderPrice3,
            'group_earn' => $groupEarn3,
            'group_nums' => $groupNums3,
        ];
        return $datas;
    }

    /**
     * 团队数据
     */
    public function group_data()
    {
        $auth = \app\common\library\Auth::instance();
        // 一级下级数
        $oneNums =  UserRecomLog::where('user_pid',$auth->id)->count();
        // 三级下级数
        $totalNums = UserRecomLog::where('user_pid',$auth->id)->where('user_ppid',$auth->id)->where('user_pppid',$auth->id)->count();

        $groupEarn1 = UserMoneyLog::where('user_id', $auth->id)
            ->where('kind', 'commission1')
//            ->where($whereEarn)
            ->order('id desc')
            ->sum('money');

        $groupEarn2 = UserMoneyLog::where('user_id', $auth->id)
            ->where('kind', 'commission2')
//            ->where($whereEarn)
            ->order('id desc')
            ->sum('money');

        $groupEarn3 = UserMoneyLog::where('user_id', $auth->id)
            ->where('kind', 'commission3')
//            ->where($whereEarn)
            ->order('id desc')
            ->sum('money');

        $data = [
            'oneNums' => $oneNums,
            'oneEarn' => $groupEarn1,
            'totalNums' => $totalNums,
            'totalEarn' => $groupEarn1 + $groupEarn2 + $groupEarn3
        ];

        return $data;

    }
    
    /**
     * 团队数据
     */
    public function group_data_new()
    {
        $auth = \app\common\library\Auth::instance();
        
        $tuanduia = $data = Db::name('system_config')->where('name','tuanduia')->value('value');
        $tuanduib = $data = Db::name('system_config')->where('name','tuanduib')->value('value');
        $tuanduic = $data = Db::name('system_config')->where('name','tuanduic')->value('value');
        
        $data = array();
        // 一级下级数
        $oneNums =  UserRecomLog::where('user_pid',$auth->id)->select()->toArray();
        $oneTotalNums = $this->getTotalNums($oneNums);
        $one = ['num'=>count($oneNums),'yongjin'=>$oneTotalNums,'rate'=>$tuanduia];
        array_push($data, $one);
        
        
        // 二级下级数
        $twoNums =  UserRecomLog::where('user_ppid',$auth->id)->select()->toArray();
        $twoTotalNums = $this->getTotalNums($twoNums);
        $two = ['num'=>count($twoNums),'yongjin'=>$twoTotalNums,'rate'=>$tuanduib];
        array_push($data, $two);
        
        
        // 三级下级数
        $sanNums =  UserRecomLog::where('user_pppid',$auth->id)->select()->toArray();
        $sanTotalNums = $this->getTotalNums($sanNums);
        $san = ['num'=>count($sanNums),'yongjin'=>$sanTotalNums,'rate'=>$tuanduic];
        array_push($data, $san);

        return $data;

    }
    public function getTotalNums($arr)
    {
        $num = 0;
        foreach ($arr as $v){
            $user = Db::name('user')->where('id',$v['user_id'])->find();
            $num += $user['yongjin'];
        }
        return round($num,2);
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
