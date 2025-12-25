<?php

namespace app\agent\model\task;

use app\admin\model\product\Product;
use app\common\model\TimeModel;

class TaskTask extends TimeModel
{

    protected $name = "task_task";

    protected $deleteTime = "delete_time";

    public static function onAfterInsert($row)
    {
        $goods = request()->param('goods/a');
        $goodIds = array_column($goods, 'goods_id');
        $productList = Product::where('id', 'in', $goodIds)->orderRaw("field(id,".implode(',', $goodIds).")")->column('*', 'id');
        $inserts = [];
        $addressSources = explode("\n", sysconfig('order', 'address_sources'));
        foreach ($goods as $good) {
            $product = $productList[$good['goods_id']];
            $inserts[] = [
                'task_id' => $row->id,
                'goods_id' => $product['id'],
                'image' => $product['image'],
                'name' => $product['title'],
                'from' => $addressSources[rand(0, count($addressSources) - 1)],
                'sort' => $good['sort'],
                'price' => $product['price'],
                'number' => $good['number'] ?: 1,
            ];
        }
        (new TaskGood())->saveAll($inserts);
    }

    public static function onBeforeUpdate($row)
    {

    }

    public static function onAfterUpdate($row)
    {
        $goods = request()->param('goods/a');
        if ($goods) {
            $goodIds = array_column($goods, 'goods_id');
            $productList = $goodIds ? Product::where('id', 'in', $goodIds)->orderRaw("field(id,".implode(',', $goodIds).")")->column('*', 'id') : [];
            $inserts = [];
            $ids = [];
            $addressSources = explode("\n", sysconfig('order', 'address_sources'));
            foreach ($goods as $good) {
                if (isset($good['id']) && $good['id']) {
                    TaskGood::where('id', $good['id'])->update(['number'=>$good['number'], 'sort'=>$good['sort']]);
                    $ids[] = $good['id'];
                } else {
                    $product = $productList[$good['goods_id']];
                    $inserts[] = [
                        'task_id' => $row->id,
                        'goods_id' => $product['id'],
                        'image' => $product['image'],
                        'name' => $product['title'],
                        'from' => $addressSources[rand(0, count($addressSources) - 1)],
                        'sort' => $good['sort'],
                        'price' => $product['price'],
                        'number' => $good['number'],
                    ];
                }
            }
//        print_r($ids);exit();
            TaskGood::where('task_id', $row->id)->whereNotIn('id', implode(',', $ids))->update(['delete_time'=>time()]);
            (new TaskGood())->saveAll($inserts);
        }
    }
    
    public function getModeList()
    {
//        return ['1'=>'即时模式1','2'=>'预制模式2','3'=>'固定模式3',];
        return ['3'=>'固定模式',];
    }

    public function getStatusList()
    {
        return ['1'=>'启用', '0'=>'禁用'];
    }

    public function goods()
    {
        return $this->hasMany(TaskGood::class, 'task_id', 'id');
    }
}