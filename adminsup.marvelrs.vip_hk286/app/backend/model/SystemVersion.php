<?php

namespace app\backend\model;

use app\common\model\TimeModel;

class SystemVersion extends TimeModel
{

    protected $name = "system_version";

    protected $deleteTime = "delete_time";

    public static function onAfterInsert($row)
    {
        if ($row->sort <= 0) {
            $row->sort = $row->id;
            $row->save();
        }
    }

    public function getStatusTextAttr($value, $data)
    {
        $statusList = $this->getStatusList();
        return $statusList[$data['status']] ?? '未知';
    }

    public function getStatusList()
    {
        return ['normal'=>'正常', 'hidden'=>'隐藏'];
    }

}