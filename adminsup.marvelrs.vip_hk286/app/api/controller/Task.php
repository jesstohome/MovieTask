<?php
namespace app\api\controller;

use app\api\model\TaskUserTask;
use app\common\model\UserAsk;
use app\common\model\UserYuorder;
use app\common\controller\Api;
use app\admin\model\product\Product;
use app\admin\model\task\TaskOrder;
use app\exception\Exception;
use think\facade\Db;

class Task extends Api
{
    protected $noNeedLogin = ['test2'];
    protected $noNeedRight = '*';


    //开发用接口可删 给用户添加任务
    public function test2($uid,$task_id){

        $task = Db::table('ea_task_task')->where('id',$task_id)->find();
        $taskGoods = Db::table('ea_task_good')->where('task_id',$task_id)->order('sort','asc')->select();
        $uTaskData=[
            'user_id'=>$uid,
            'sn' => 'EL'.time(),
            'task_id'=>$task_id,
            'name'=>$task['name'],
            'proportion'=>$task['proportion'],
            'status'=>1,
            'total_num'=>count($taskGoods),
            'done_num'=>0,
            'done_price'=>0.00,
            'create_time' => time()
        ];

        $uOrder = [];

        Db::startTrans();
        try {
            $utaskId =  Db::table('ea_task_user_task')->strict(false)->insertGetId($uTaskData);
            foreach ($taskGoods as $k=>$v){
                $uOrder[$k] = [
                    'u_task_id'=>$utaskId,
                    'user_id'=>$uid,
                    'image'=>$v['image'],
                    'name'=>$v['name'],
                    'from'=>$v['from'],
                    'sort'=>$v['sort'],
                    'price'=>$v['price'],
                    'number'=>$v['number'],
                    'status'=>1,
                    'create_time' => time()
                ];
            }
            Db::table('ea_task_order')->strict(false)->insertAll($uOrder);
            // 提交事务
            Db::commit();
            echo '1';
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            echo $e->getMessage();
        }
    }
    //获取任务
    public function getTask(){
        //用负1比较是因为系统会有小数点，前端会四舍五入，导致前端显示余额0，实际上是负小数点
        if(-1>$this->auth->money){
            $this->error(__('Insufficient balance, please recharge first'));
        }
        $level = DB::table('ea_user_level')->where('level',$this->auth->level)->find();
        
        
        //如果有已经进行中的任务
        $hasTask = UserAsk::where('user_id',$this->auth->id)->where('status',0)->find();
        if($hasTask){
            $this->error(__('Please wait patiently for the order'));
        }
        $TaskOrderstatus = TaskOrder::where('user_id',$this->auth->id)->where('status',1)->find();
        if($TaskOrderstatus){
            //更新状态为记录列表展示
            if($TaskOrderstatus['yongjin_rate'] > 0){
                $yongjin_rate = $TaskOrderstatus['yongjin_rate'];
            }else{
                
                $yongjin_rate = $level['earn_rate'];
            }
            $TaskOrderstatus['shouyi'] = number_format($TaskOrderstatus['price']*$TaskOrderstatus['number'] * ($yongjin_rate/100));
            TaskOrder::where('id',$TaskOrderstatus['id'])->update(['show_status'=>1]);
            $this->success(__('Get task success'),$TaskOrderstatus);
        }
        //判断是否有预派单
        $res = UserYuorder::where(['user_id'=>$this->auth->id,'status'=>0,'liandan_id'=>null])->order('id','asc')->find();
        if(!empty($res)){
            if($res['counts']==1){
                
                //后加自动派单模式下预排单的数量也累计统计
                if($this->auth->ask_status == 1){
                    $querenask = UserAsk::where('user_id',$this->auth->id)->where('status',1)->where('type',2)->where('number', '<',$level['order_num'])->order('id','desc')->find();
                    if(!$querenask){
                        $userask           = new UserAsk;
                        $userask->user_id     = $this->auth->id;
                        $userask->create_time     = time();
                        $userask->update_time     = time();
                        $userask->type     = 2;
                        $userask->save();
                        $this->error(__('Please wait patiently for the order'));
                    }
                    UserAsk::where(['id'=>$querenask['id']])->save(['number'=>$querenask['number'] + 1]);
                }
                
                
                $product = Product::where('id',$res['goods_id'])->find();
                $TaskOrder = new TaskOrder;
                $TaskOrder->user_id = $this->auth->id;
                $TaskOrder->sn_id = 'SN' . date('Ymd') . substr(uniqid(), 7);
                $TaskOrder->image = $product['image'];
                $TaskOrder->name = $product['title'];
                $TaskOrder->from = $res['goods_id'];
                $TaskOrder->price = $product['price'];
                $TaskOrder->yongjin_rate = $res['yongjin_rate'];
                $TaskOrder->number = $res['number'];
                $TaskOrder->status = 1;
                $TaskOrder->show_status = 1;
                $TaskOrder->order_type = 2;
                if($res['liandan_status'] == 1){
                    $TaskOrder->liandan_status = 1;
                    $TaskOrder->liandan_id = $res['id'];
                }
                $TaskOrder->save();
                UserYuorder::where(['id'=>$res['id']])->save(['status'=>1]);
                $TaskOrderstatus = TaskOrder::where('user_id',$this->auth->id)->where('status',1)->find();
                if($TaskOrderstatus['yongjin_rate'] > 0){
                    $yongjin_rate = $TaskOrderstatus['yongjin_rate'];
                }else{
                    $yongjin_rate = $level['earn_rate'];
                }
                $TaskOrderstatus['shouyi'] = number_format($TaskOrderstatus['price']*$TaskOrderstatus['number'] * ($yongjin_rate/100));
                
                
                $this->success(__('Get task success'),$TaskOrderstatus);
            }else{
                UserYuorder::where(['id'=>$res['id']])->save(['counts'=>$res['counts'] - 1]);
            }
        }
        //自动派单
        if($this->auth->ask_status == 1){
            
            //验证当天是否有后台确认
            $querenask = UserAsk::where('user_id',$this->auth->id)->where('status',1)->where('type',2)->where('number', '<',$level['order_num'])->order('id','desc')->find();
            if(!$querenask){
                $userask           = new UserAsk;
                $userask->user_id     = $this->auth->id;
                $userask->create_time     = time();
                $userask->update_time     = time();
                $userask->type     = 2;
                $userask->save();
                $this->error(__('Please wait patiently for the order'));
            }
            //自动派单限制单量
            // $order_cont = TaskOrder::where('user_id', $this->auth->id)->where('status', 2)->whereTime('create_time', 'today')->count();
        
            // if($order_cont >= $level['order_num']){
            //   $this->error(__('Please contact customer service')); 
            // }
            //$res = Product::where('price','between',[$this->auth->ask_min,$this->auth->ask_max])->orderRaw('rand()')->find();
            $res = Product::where('price', '>=', $this->auth->ask_min)->where('price', '<=', $this->auth->ask_max)->orderRaw('rand()')->limit(1)->find();
            if($res){
                $TaskOrder = new TaskOrder;
                $TaskOrder->user_id = $this->auth->id;
                $TaskOrder->sn_id = 'SN' . date('Ymd') . substr(uniqid(), 7);
                $TaskOrder->image = $res['image'];
                $TaskOrder->name = $res['title'];
                $TaskOrder->from = $res['id'];
                $TaskOrder->price = $res['price'];
                if($this->auth->yongjin_rate > 0){
                    $TaskOrder->yongjin_rate = $this->auth->yongjin_rate;
                }
                $TaskOrder->number = 1;
                $TaskOrder->status = 1;
                $TaskOrder->show_status = 1;
                $TaskOrder->order_type = 0;
                $TaskOrder->save();
                $TaskOrderstatus = TaskOrder::where('user_id',$this->auth->id)->where('status',1)->find();
                if($TaskOrderstatus['yongjin_rate'] > 0){
                    $yongjin_rate = $TaskOrderstatus['yongjin_rate'];
                }else{
                    $yongjin_rate = $level['earn_rate'];
                }
                $TaskOrderstatus['shouyi'] = number_format($TaskOrderstatus['price']*$TaskOrderstatus['number'] * ($yongjin_rate/100));
                
                UserAsk::where(['id'=>$querenask['id']])->save(['number'=>$querenask['number'] + 1]);
                $this->success(__('Get task success'),$TaskOrderstatus);
            }else{
                $this->error(__('There is no matching product in the current system, and it has been sold out'));
            }
            
        }
        
        $userask           = new UserAsk;
        $userask->user_id     = $this->auth->id;
        $userask->create_time     = time();
        $userask->update_time     = time();
        $userask->save();
        $this->success(__('Please wait patiently for the order'),false);
    }

    //获取任务
    public function getTaskold(){
        //如果有已经进行中的任务
        $hasTask = Db::table('ea_task_user_task')->where('user_id',$this->auth->id)->where('status',2)->whereNull('delete_time')->find();
        if($hasTask){
            $this->error(__('You have a task in progress, please complete it first'));
        }
        //默认获取最新任务
        $task = Db::table('ea_task_user_task')->where('user_id',$this->auth->id)->where('status',1)->whereNull('delete_time')->find();
        
        if (!$task){
            $this->error(__('You cannot open official tasks, please contact your account manager for permission'));
        }
//        更新状态
        $openTask = Db::table('ea_task_user_task')->where('id',$task['id'])->update(['status'=>2,'update_time'=>time()]);
        if ($openTask){
            $this->success(__('Get task success'),$this->auth->id);
        }else {
            $this->success(__('Network error, please try again later'), $this->auth->id);
        }
    }

    //任务列表
    public function taskList(){

        $params['status'] = $this->request->param('status/d','all');

//        $list = Db::table('ea_task_user_task')
//            ->field('id,sn,proportion,task_id,create_time,total_num,done_price,done_num,status')
//            ->where('user_id',$this->auth->id)
//            ->where('status',$status)
//            ->whereNull('delete_time')
//            ->select();
        // var_dump($this->auth->id);die;
        $list = (new TaskUserTask())->list_data($this->auth->id, $params);
        $this->success('',$list);
    }

    //任务详情
    public function taskDetail(){
        $id = $this->request->param('id/d','');
        if(!$id){
            $this->error(__('Parameter error'));
        }
        $uTask = Db::table('ea_task_user_task')->where('id',$id)->where('user_id',$this->auth->id)->whereNull('delete_time')->find();
        if(!$uTask){
            $this->error(__('Parameter error'));
        }

        $head = ['principal'=>round($uTask['done_price'],2),'commission'=>round($uTask['done_price']*($uTask['proportion']/100),2)];

        if ($uTask['status']==3){
            $list =  Db::table('ea_task_order')->where('u_task_id',$id)->where('user_id',$this->auth->id)->order('sort','desc')->select();
            $doing = [];
        }else{
            $list = Db::table('ea_task_order')->where('u_task_id',$id)->where('user_id',$this->auth->id)
                ->where('status',2)->order('sort','desc')->select();
            $doing = Db::table('ea_task_order')->where('u_task_id',$id)->where('user_id',$this->auth->id)
                ->where('status',1)->order('sort','asc')->find();
            // $doing['create_time'] = date('Y-m-d H:i:s',$doing['create_time']);
            $doing = [$doing];
        }
        $this->success('',['head'=>$head,'rate'=>$uTask['proportion'],'done'=>$list,'doing'=>$doing]);

    }



    //完成订单
    public function finishOrder(){
        $id = $this->request->param('id/d','');
        $order = Db::table('ea_task_order')->where('id',$id)->where('user_id',$this->auth->id)->where('status',1)->find();
        if(!$order){
            $this->error(__('The order could not be completed'));
        }
        //检查余额
        if($order['price']*$order['number']>$this->auth->money && $order['order_type'] != 2){
            $this->error(__('Insufficient balance, please recharge first'));
        }
        //用负1比较是因为系统会有小数点，前端会四舍五入，导致前端显示余额0，实际上是负小数点
        if(-1>$this->auth->money){
            $this->error(__('Insufficient balance, please recharge first'));
        }
        $level = Db::table('ea_user_level')->where('level',$this->auth->level)->find();
        //获取邀请记录表
        $recomLog = \app\api\model\UserRecomLog::where('user_id', $this->auth->id)->order('id desc')->find();
        $tuanduia = $data = Db::name('system_config')->where('name','tuanduia')->value('value');
        $tuanduib = $data = Db::name('system_config')->where('name','tuanduib')->value('value');
        $tuanduic = $data = Db::name('system_config')->where('name','tuanduic')->value('value');
        //dump($this->auth->user_pid);exit;
        $yongjin_rate = $level['earn_rate'];
        //判断是否使用订单中佣金比例
        if($order['yongjin_rate'] > 0){
            $yongjin_rate = $order['yongjin_rate'];
        }
        
        //判断是否有联单
        if($order['liandan_status'] == 1){
            $liandandata = UserYuorder::where(['user_id'=>$this->auth->id,'status'=>0,'liandan_id'=>$order['liandan_id']])->order('id','asc')->find();
            if(!empty($liandandata)){
                $product = Product::where('id',$liandandata['goods_id'])->find();
            }else{
                //读取需要结算的联单数据
                $liandanjiesuan = Db::table('ea_task_order')->where('liandan_id',$order['liandan_id'])->select();
            }
        }
        
        
        Db::startTrans();
        try {
            $finance= new \app\common\model\User();
            //订单为预派单并且爆弹状态时
            if($order['order_type']==2 && $order['bao_status']==1){
                Db::name('task_order')->where('id',$id)->save(['status'=>2,'update_time'=>time()]);
                //联单状态不返还佣金
                if($order['liandan_status'] == 1){
                    //联单订单继续派单
                    if(!empty($liandandata)){
                        $paidandata['user_id'] = $this->auth->id;
                        $paidandata['sn_id'] = 'SN' . date('Ymd') . substr(uniqid(), 7);
                        $paidandata['image'] = $product['image'];
                        $paidandata['name'] = $product['title'];
                        $paidandata['from'] = $liandandata['goods_id'];
                        $paidandata['price'] = $product['price'];
                        $paidandata['yongjin_rate'] = $liandandata['yongjin_rate'];
                        $paidandata['number'] = $liandandata['number'];
                        $paidandata['status'] = 1;
                        $paidandata['show_status'] = 1;
                        $paidandata['order_type'] = 2;
                        $paidandata['liandan_status'] = 1;
                        $paidandata['liandan_id'] = $liandandata['liandan_id'];
                        $paidandata['create_time'] = time();
                        $paidandata['update_time'] = time();
                        Db::name('task_order')->insert($paidandata);
                        
                        Db::name('user_yuorder')->where(['id'=>$liandandata['id']])->save(['status'=>1]);
                    }else{
                        //联单完成更新联单状态
                        Db::name('task_order')->where('liandan_id',$order['liandan_id'])->save(['liandan_status'=>2,'update_time'=>time()]);
                        //返还本金并增加佣金
                        if($liandanjiesuan){
                            foreach($liandanjiesuan as $k => $v){
                                if($v['yongjin_rate'] > 0){
                                    $yongjin_rate = $v['yongjin_rate'];
                                }
                                //增加佣金
                                Db::name('user')->where('id', $this->auth->id)
                                ->inc('yongjin', $v['price']*$v['number']*($yongjin_rate/100))
                                ->update();
                                $finance->money($v['price']*$v['number'], $this->auth->id, 'amountback', 'amountback', ['order_id'=>$v['id']]);
                                $finance->money($v['price']*$v['number']*($yongjin_rate/100), $this->auth->id, 'order_earn', 'order_earn', ['order_id'=>$v['id']]);
                                if($recomLog && $this->auth->user_pid){
                                    // 发放 一级佣金收益
                                    $finance->money($v['price']*$v['number']*($tuanduia/100), $this->auth->user_pid, 'First-tier commission income', 'commission1', ['order_id'=>$v['id'], 'user_id'=>$this->auth->id]);
        
                                    if ($recomLog['user_ppid'] > 0) {
                                        // 发放 二级佣金收益
                                        $finance->money($v['price']*$v['number']*($tuanduib/100), $recomLog['user_ppid'], 'Secondary commission income', 'commission2', ['order_id'=>$v['id'], 'order_earn_id'=>$this->auth->id]);
                                    }
                                    if ($recomLog['user_pppid'] > 0) {
                                        // 发放 三级佣金收益
                                        $finance->money($v['price']*$v['number']*($tuanduic/100), $recomLog['user_pppid'], 'Tertiary commission income', 'commission3', ['order_id'=>$v['id'], 'order_earn_id'=>$this->auth->id]);
                                    }
                                }
                            }
                        }
                    }
                }else{
                   //增加佣金
                    Db::name('user')->where('id', $this->auth->id)
                    ->inc('yongjin', $order['price']*$order['number']*($yongjin_rate/100))
                    ->update();
                    //返还本金并增加佣金
                    $finance->money($order['price']*$order['number'], $this->auth->id, 'amountback', 'amountback', ['order_id'=>$id]);
                    $finance->money($order['price']*$order['number']*($yongjin_rate/100), $this->auth->id, 'order_earn', 'order_earn', ['order_id'=>$id]);
                    
                    if($recomLog && $this->auth->user_pid){
                            // 发放 一级佣金收益
                                $finance->money($order['price']*$order['number']*($tuanduia/100), $this->auth->user_pid, 'First-tier commission income', 'commission1', ['order_id'=>$id, 'user_id'=>$this->auth->id]);
    
                            if ($recomLog['user_ppid'] > 0) {
                                // 发放 二级佣金收益
                                $finance->money($order['price']*$order['number']*($tuanduib/100), $recomLog['user_ppid'], 'Secondary commission income', 'commission2', ['order_id'=>$id, 'order_earn_id'=>$this->auth->id]);
                            }
                            if ($recomLog['user_pppid'] > 0) {
                                // 发放 三级佣金收益
                                $finance->money($order['price']*$order['number']*($tuanduic/100), $recomLog['user_pppid'], 'Tertiary commission income', 'commission3', ['order_id'=>$id, 'order_earn_id'=>$this->auth->id]);
                            }
                    } 
                }
            }else{
                //如果与派单金额过大标记爆单
                if($order['order_type']==2 && $order['price']*$order['number']>$this->auth->money){
                    //冻结用户余额显示到订单，并扣除差多少以提醒用户
                    Db::name('task_order')->where('id',$id)->save(['bao_status'=>1,'dongjie'=>$this->auth->money,'update_time'=>time()]);
                    $finance->money(0-($order['price']*$order['number']), $this->auth->id, 'consume', 'consume', ['order_id'=>$id]);
                }else{
                    Db::name('task_order')->where('id',$id)->save(['status'=>2,'dongjie'=>$order['price']*$order['number'],'update_time'=>time()]);
                    $finance->money(0-$order['price']*$order['number'], $this->auth->id, 'consume', 'consume', ['order_id'=>$id]);
                    
                    if($order['liandan_status'] == 1){
                                
                            //联单订单继续派单
                            if(!empty($liandandata)){
                                $paidandata['user_id'] = $this->auth->id;
                                $paidandata['sn_id'] = 'SN' . date('Ymd') . substr(uniqid(), 7);
                                $paidandata['image'] = $product['image'];
                                $paidandata['name'] = $product['title'];
                                $paidandata['from'] = $liandandata['goods_id'];
                                $paidandata['price'] = $product['price'];
                                $paidandata['yongjin_rate'] = $liandandata['yongjin_rate'];
                                $paidandata['number'] = $liandandata['number'];
                                $paidandata['status'] = 1;
                                $paidandata['show_status'] = 1;
                                $paidandata['order_type'] = 2;
                                $paidandata['liandan_status'] = 1;
                                $paidandata['liandan_id'] = $liandandata['liandan_id'];
                                $paidandata['create_time'] = time();
                                $paidandata['update_time'] = time();
                                Db::name('task_order')->insert($paidandata);
                                
                                Db::name('user_yuorder')->where(['id'=>$liandandata['id']])->save(['status'=>1]);
                            }else{
                                //联单完成更新联单状态
                                Db::name('task_order')->where('liandan_id',$order['liandan_id'])->save(['liandan_status'=>2,'update_time'=>time()]);
                                //返还本金并增加佣金
                                if($liandanjiesuan){
                                    foreach($liandanjiesuan as $k => $v){
                                        if($v['yongjin_rate'] > 0){
                                            $yongjin_rate = $v['yongjin_rate'];
                                        }
                                        //增加佣金
                                        Db::name('user')->where('id', $this->auth->id)
                                        ->inc('yongjin', $v['price']*$v['number']*($yongjin_rate/100))
                                        ->update();
                                        $finance->money($v['price']*$v['number'], $this->auth->id, 'amountback', 'amountback', ['order_id'=>$v['id']]);
                                        $finance->money($v['price']*$v['number']*($yongjin_rate/100), $this->auth->id, 'order_earn', 'order_earn', ['order_id'=>$v['id']]);
                                        if($recomLog && $this->auth->user_pid){
                                            // 发放 一级佣金收益
                                            $finance->money($v['price']*$v['number']*($tuanduia/100), $this->auth->user_pid, 'First-tier commission income', 'commission1', ['order_id'=>$v['id'], 'user_id'=>$this->auth->id]);
                
                                            if ($recomLog['user_ppid'] > 0) {
                                                // 发放 二级佣金收益
                                                $finance->money($v['price']*$v['number']*($tuanduib/100), $recomLog['user_ppid'], 'Secondary commission income', 'commission2', ['order_id'=>$v['id'], 'order_earn_id'=>$this->auth->id]);
                                            }
                                            if ($recomLog['user_pppid'] > 0) {
                                                // 发放 三级佣金收益
                                                $finance->money($v['price']*$v['number']*($tuanduic/100), $recomLog['user_pppid'], 'Tertiary commission income', 'commission3', ['order_id'=>$v['id'], 'order_earn_id'=>$this->auth->id]);
                                            }
                                        }
                                    }
                                }
                            }
                        
                    }else{
                       Db::name('user')->where('id', $this->auth->id)
                        ->inc('yongjin', $order['price']*$order['number']*($yongjin_rate/100))
                        ->update();
                        // 返还本金
                        $finance->money($order['price']*$order['number'], $this->auth->id, 'amountback', 'amountback', ['order_id'=>$id]);
                        $finance->money($order['price']*$order['number']*($yongjin_rate/100), $this->auth->id, 'order_earn', 'order_earn', ['order_id'=>$id]);
                        
                        if($recomLog && $this->auth->user_pid){
                            
                            // 发放 一级佣金收益
                                $finance->money($order['price']*$order['number']*($tuanduia/100), $this->auth->user_pid, 'First-tier commission income', 'commission1', ['order_id'=>$id, 'user_id'=>$this->auth->id]);
    
                            if ($recomLog['user_ppid'] > 0) {
                                // 发放 二级佣金收益
                                $finance->money($order['price']*$order['number']*($tuanduib/100), $recomLog['user_ppid'], 'Secondary commission income', 'commission2', ['order_id'=>$id, 'order_earn_id'=>$this->auth->id]);
                            }
                            if ($recomLog['user_pppid'] > 0) {
                                // 发放 三级佣金收益
                                $finance->money($order['price']*$order['number']*($tuanduic/100), $recomLog['user_pppid'], 'Tertiary commission income', 'commission3', ['order_id'=>$id, 'order_earn_id'=>$this->auth->id]);
                            }
                        } 
                    }
                // if($utaskleft == 1){
                //     // 到佣金余额
                    
                }
                
            }
            
            

            // }
            Db::commit();
        } catch (\Exception $e) {
            Db::rollback();
            $this->error($e->getMessage() ?: __('Submit fail'));
        }
        $this->success(__('Operation completed'));

    }
    public function finishOrderold(){
        $id = $this->request->param('id/d','');
        $order = Db::table('ea_task_order')->where('id',$id)->where('user_id',$this->auth->id)->where('status',1)->find();
        if(!$order){
            $this->error(__('The order could not be completed'));
        }

        //是否为当前要做的订单的ID
        $doing = Db::table('ea_task_order')->where('u_task_id',$order['u_task_id'])->where('user_id',$this->auth->id)
            ->where('status',1)->order('sort','asc')->find();
        if(!$doing){
            $this->error(__('The order could not be completed'));
        }
        if($doing['id']!=$id){
            $this->error(__('The order could not be completed'));
        }
        //检查余额
        if($doing['price']>$this->auth->money){
            $this->error(__('Insufficient balance, please recharge first'));
        }
        //检查是否完成所有订单
        $uTask = Db::table('ea_task_user_task')->where('id',$order['u_task_id'])->where('status',2)->whereNull('delete_time')->find();
        if(!$uTask){
            $this->error(__('The order could not be completed'));
        }


        $uTaskUpdate = [
            'done_num'=>$uTask['done_num']+1,
            'done_price'=>$uTask['done_price']+$order['price'],
            'update_time'=>time(),
        ];
        $utaskleft = Db::table('ea_task_order')->where('u_task_id',$order['u_task_id'])->where('status',1)->count();
        // if($uTask['total_num'] == $uTaskUpdate['done_num']){
        //     $uTaskUpdate['status'] = 3;
        // }
        if($utaskleft == 1){
            $uTaskUpdate['status'] = 3;
        }


        Db::startTrans();
        try {
            $finance= new \app\common\model\User();
            Db::table('ea_task_user_task')->where('id',$order['u_task_id'])->save($uTaskUpdate);
            Db::name('task_order')->where('id',$id)->save(['status'=>2,'update_time'=>time()]);
            $finance->money(0-$doing['price'], $this->auth->id, 'consume', 'consume', ['order_id'=>$id]);
            if($utaskleft == 1){
                // 到佣金余额
                Db::name('user')->where('id', $this->auth->id)
                ->inc('yongjin', $uTaskUpdate['done_price']*($uTask['proportion']/100))
                ->update();
                // 返还本金
                $finance->money($uTaskUpdate['done_price'], $this->auth->id, 'amountback', 'amountback', ['order_id'=>$id]);
                $finance->money($uTaskUpdate['done_price']*($uTask['proportion']/100), $this->auth->id, 'order_earn', 'order_earn', ['order_id'=>$id]);

            }
            Db::commit();
        } catch (\Exception $e) {
            Db::rollback();
            $this->error($e->getMessage() ?: __('Submit fail'));
        }
        $this->success(__('Operation completed'));

    }




}