<?php

namespace app\backend\model\product;

use app\common\model\TimeModel;

class Product extends TimeModel
{

    protected $name = "product";

    protected $deleteTime = "delete_time";

    /**
     * 结算方式
     * @return string[]
     */
    public function getSettleTypeList()
    {
        return [
            1 => '每日派息,到期返本',
            2 => '每周派息,到期返本',
            3 => '每月派息,到期返本',
            4 => '到期返本返息',
        ];
    }

    public function getStatusList()
    {
        return [
            0 => '待售',
            1 => '在售',
            2 => '售罄'
        ];
    }

    public function getSettleTypeTextAttr($value, $data)
    {
        $settleTypeList = $this->getSettleTypeList();
        return $settleTypeList[$data['settle_type']] ?? '未知';
    }

    public function getStatusTextAttr($value, $data)
    {
        $statusList = $this->getStatusList();
        return $statusList[$data['status']] ?? '未知';
    }

}