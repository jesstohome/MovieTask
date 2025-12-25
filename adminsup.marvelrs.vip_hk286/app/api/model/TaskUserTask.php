<?php

namespace app\api\model;

use app\common\model\TimeModel;
use think\Exception;
use think\facade\Db;

class TaskUserTask extends TimeModel
{

    protected $name = "task_user_task";

    protected $deleteTime = 'delete_time';

    protected $createTime = false;


    public function user()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_id', 'id');
    }

    /**
     * 任务列表
     * @param $user_id
     * @param $params
     */
     
    public function list_data($user_id, $params)
    {
        $where = ['show_status'=>1];
        if ($params['status'] > 0) {
            $where = ['status' => $params['status']];
            // if($params['status'] == 1){
            //     $limit = 1;
            // }
        }
        $list = DB::table('ea_task_order')
            ->where('user_id',$user_id)->where($where)->order('id', 'desc')->select()->toArray();
        foreach ($list as $key=>$value) {
            $list[$key]['create_time'] = date('Y-m-d H:i:s',$value['create_time']);
            // $task = Db::table('ea_task_user_task')->where('id',$value['u_task_id'])->find();
            if($value['yongjin_rate'] > 0){
               $yongjin_rate = $value['yongjin_rate'];
            }else{
                $user = DB::table('ea_user')->where('id',$user_id)->find();
                $level = DB::table('ea_user_level')->where('level',$user['level'])->find();
                $yongjin_rate = $level['earn_rate'];
            }
            
            $list[$key]['order_id'] = $value['id'];
            $list[$key]['Desc'] = 'x'.$value['number'];
            // // $list[$key]['shouyi'] = number_format($value['price'] * ($task['proportion']/100),2);
            $list[$key]['shouyi'] = number_format($value['price']*$value['number'] * ($yongjin_rate/100));
            $list[$key]['price'] = number_format($value['price']*$value['number']);
        }

        return $list;
        
    }
    public function list_dataold($user_id, $params)
    {
        $where = [];
        if ($params['status'] > 0) {
            $where = ['status' => $params['status']];
            if($params['status'] == 1){
                $limit = 1;
            }
        }
        
        $list = DB::table('ea_task_order')
            ->where('user_id',$user_id);
        if($params['status'] == 0){
            $wei = DB::table('ea_task_order')
                ->where('user_id',$user_id)
                ->where('status',1)
                ->order('create_time desc')
                ->order('sort asc')
                ->limit(1)
                ->select()
                ->toArray();
            // var_dump($wei);die;
            foreach($wei as $key1=>$value1){
                $task = Db::table('ea_task_user_task')->where('id',$value1['u_task_id'])->find();
                if($task['status'] != 2){
                    $wei = [];
                }
            }
            $list = $list->whereIn('status',[2,3])->select()->toArray();
            $list = array_merge($wei,$list);
            
        }else{
            if(isset($limit) && $limit == 1){
                $list = $list->where($where)->order('sort asc')->limit($limit)->select()->toArray();
                foreach($list as $key1=>$value1){
                $task = Db::table('ea_task_user_task')->where('id',$value1['u_task_id'])->find();
                if($task['status'] != 2){
                    $list = [];
                }
            }
            }else {
                $list = $list->where($where)->order('id DESC')->select()->toArray();
            }
        }
        
        
        foreach ($list as $key=>$value) {
            $list[$key]['create_time'] = date('Y-m-d H:i:s',$value['create_time']);
            $task = Db::table('ea_task_user_task')->where('id',$value['u_task_id'])->find();
            $list[$key]['order_id'] = $value['id'];
            // $list[$key]['shouyi'] = number_format($value['price'] * ($task['proportion']/100),2);
            $list[$key]['shouyi'] = number_format($value['price'] * ($task['proportion']/100));
            $list[$key]['price'] = number_format($value['price']);
        }

        return $list;
    }
}