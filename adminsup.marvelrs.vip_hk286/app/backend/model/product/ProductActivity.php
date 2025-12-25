<?php

namespace app\backend\model\product;

use app\common\model\TimeModel;

class ProductActivity extends TimeModel
{

    protected $name = "product_activity";

    protected $deleteTime = "delete_time";

    public static function onAfterWrite($row)
    {
        if ($row->status == 1) {
            Product::where('id', $row->product_id)->order('id desc')->update(['activity_id'=>$row->id]);
        } else {
            Product::where('id', $row->product_id)->order('id desc')->update(['activity_id'=>0]);
        }
    }

    public function getStatusList()
    {
        return [
            0 => '下架',
            1 => '上架'
        ];
    }
    

}