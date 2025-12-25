<?php
namespace app\api\controller;

use app\admin\model\agent\AgentSystemAdmin;
use app\BaseController;
use app\api\model\Product;
use app\common\model\OrderTopup;
use app\common\model\TopupStat;
use think\facade\Queue;
use think\facade\Db;

class Test extends BaseController
{

    public function update_goods()
    {
        exit();
        $Product = new Product();
        $page = 1;
        while ($page <= 60) {
            $list = Db::table('good')->order('id asc')->page($page, 20)->select();
            if (empty($list)) break;

            $inserts = [];
            foreach ($list as $item) {
                $level = 1;
                if ($item['price'] > 10000) {
                    $level = 6;
                } elseif ($item['price'] > 5000) {
                    $level = 5;
                } elseif ($item['price'] > 2000) {
                    $level = 4;
                } elseif ($item['price'] > 1000) {
                    $level = 3;
                } elseif ($item['price'] > 100) {
                    $level = 2;
                } elseif ($item['price'] > 10) {
                    $level = 1;
                }
                $inserts[] = [
                    'title'=>$item['name'],
                    'image'=>'/uploads/img/'.$item['img'],
                    'price'=>$item['price'],
                    'level' => $level
                ];
            }
            $Product->saveAll($inserts);
//            break;

            usleep(1000);
            $page++;
        }

        echo 'SUCCESS';
    }

//    public function aldjflajfljald()
//    {
//        $adddate = $this->request->param('adddate/s');
//        $page = 1;
//        while ($page < 20) {
//            $list = OrderTopup::where('status', 'payed')->whereDay('pay_time', $adddate)->order('id desc')->page($page, 10)->select();
//            if ($list->isEmpty()) {
//                break;
//            }
//
//            foreach ($list as $item) {
//                TopupStat::save_data($item->user_id, $item->agent_id, 0, $item->pay_time);
//            }
//
//            $page++;
//            usleep(1000);
//        }
//
//        echo 'SUCCESS';
//    }

//    public function lajdlfajlfere()
//    {
//        $adddate = $this->request->param('adddate/s');
//
//        $addtime = strtotime($adddate.' 23:59:59');
//        $AgentStat = new \app\common\model\AgentStat();
//        $page = 1;
//        while ($page < 20) {
//            $agentList = AgentSystemAdmin::whereTime('create_time', '<=', $addtime)->order('id asc')->page($page, 5)->select();
//            if ($agentList->isEmpty()) {
//                break;
//            }
//
//            foreach ($agentList as $agent) {
//                $AgentStat->save_history($agent, $adddate);
//            }
//
//            $page++;
//            usleep(1000);
//        }
//
//        echo 'SUCCESS';
//    }
}