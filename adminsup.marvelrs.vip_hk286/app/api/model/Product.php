<?php

namespace app\api\model;

use app\common\model\TimeModel;

/**
 * 产品
 */
class Product extends TimeModel
{
    protected $deleteTime = 'delete_time';
    // 追加属性
    protected $append = [
    ];

    public function getImageAttr($value)
    {
        return $value ? deal_images($value) : $value;
    }

    public function getStatusTextAttr($value, $data)
    {
        $statusList = [0=>__('Product status0'), 1=>__('Product status1'), 2=>__('Product status2')];
        return $statusList[$data['status']] ?? __('Invalid parameters');
    }

    /**
     * 产品列表
     * @return void
     */
    public function list_data()
    {
        $auth = \app\common\library\Auth::instance();


        $today = date('Y-m-d');
        $list = $this->withoutField('stock,settle_type,update_time,delete_time')->order('activity_id desc, sort desc, id desc')->select(); // where('status', 1)->
        foreach ($list as $key=>$item) {
            if ($item->activity_id) {
                $activity = ProductActivity::where('id', $item->activity_id)->where('status', 1)->withoutField('create_time,update_time,delete_time')->find();
                if (empty($activity)) continue;

                $vipDayEarn = $activity['vip'.($auth->level ?: 1).'_day_earn'];
                $totalDayEarn = $vipDayEarn * $item->days;
                $totalMonthEarn = $item->days >= 30 && $item->month_earn > 0 ? floor($item->days / 30) * $item->month_earn : 0;
                $item->total_earn = bcadd($totalDayEarn, $totalMonthEarn, 2);

                if (date('w') != $activity->sale_week) {
                    $item->status = 0; // 不在销售日期，显示未开始
                }
                $item->activity = $activity;
            } else {
                // 判断是否在销售时间内
                if ($item->start_date && $item->start_date != '0000-00-00' && $today < $item->start_date) {
                    $item->status = 0; // 不在销售日期，显示未开始
                } elseif ($item->end_date && $item->end_date != '0000-00-00' && $today > $item->end_date) {
                    $item->status = 2; // 不在销售日期，显示未开始
                }
            }
            $item->status_text = $item->status_text;
        }

        return $list;
    }
}
