<?php

namespace app\admin\model;

use app\common\model\TimeModel;

class YuebaoOrder extends TimeModel
{

    protected $name = "yuebao_order";
    protected $createTime = 'add_time';
    protected $autoWriteTimestamp = true;

    protected $updateTime = false;
    
    // 访问器：格式化日期  
    public function getJiesuanTimeAttr($value, $data)  
    {  
        return date('Y-m-d H:i:s', $data['jiesuan_time']); // 将时间戳转换为可读的日期格式  
    } 
    
    

}