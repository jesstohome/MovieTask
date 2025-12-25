<?php

namespace app\admin\model\task;

use app\admin\model\product\Product;
use app\common\model\TimeModel;
use think\Exception;
use think\facade\Db;

class TaskOrderUser extends TimeModel
{

    protected $name = "task_user_task";

    protected $deleteTime = "delete_time";

    public function user()
    {
        return $this->belongsTo(\app\admin\model\user\User::class, 'user_id', 'id');
    }


    /**
     * 添加订单
     * @param array $data
     * @return bool
     * @throws Exception
     */
    public function addOrder($data = [])
    {

        $goodIds = array_column($data['goods'], 'goods_id');
        $productList = Product::where('id', 'in', $goodIds)->orderRaw("field(id,".implode(',', $goodIds).")")->column('*', 'id');
        $inserts = [];
        $addressSources = explode("\n", sysconfig('order', 'address_sources'));
        $maxSort = (new TaskOrder())->where('u_task_id',$data['id'])->where('user_id',$data['user_id'])->max('sort');
        $num = 0;
        foreach ($data['goods'] as $good) {
            $product = $productList[$good['goods_id']];
            $inserts[] = [
                'u_task_id' => $data['id'],
                'user_id' => $data['user_id'],
//                'goods_id' => $product['id'],
                'image' => $product['image'],
                'name' => $product['title'],
                'from' => $addressSources[rand(0, count($addressSources) - 1)],
                'sort' => $maxSort + $good['sort'],
                'price' => $product['price'],
                'number' => $good['number'] ?: 1,
                'status' => 1,
            ];
            $num++;
        }

        Db::startTrans();
        try {
            $result = (new TaskOrder())->saveAll($inserts);
            $this->where('id',$data['id'])->inc('total_num',$num)->update();

            Db::commit();
        } catch (\Exception $e) {
            Db::rollback();
            throw new Exception($e->getMessage());
        }
        return true;
    }

}