<?php

namespace app\agent\model\product;

use app\common\model\TimeModel;

class Product extends TimeModel
{

    protected $name = "product";

    protected $deleteTime = "delete_time";

    public static function onBeforeWrite($row)
    {
        $totalDayEarn = $row->day_earn > 0 && $row->days > 0 ? $row->day_earn * $row->days : 0;
        $totalMonthEarn = $row->month_earn > 0 && $row->days >= 30 ? (floor($row->days / 30) * $row->month_earn) : 0;

        $row->total_earn = bcadd($totalDayEarn, $totalMonthEarn, 2);
    }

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