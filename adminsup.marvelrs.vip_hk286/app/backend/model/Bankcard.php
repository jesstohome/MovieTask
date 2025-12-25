<?php

namespace app\backend\model;

use app\common\model\TimeModel;

class Bankcard extends TimeModel
{

    protected $name = "bankcard";

    protected $deleteTime = false;

    
//    public function setLogoAttr($value, $data)
//    {
//        return $value ? strstr($value, '/upload/') : $value;
//    }

    public function getLogoAttr($value, $data)
    {
        return deal_images($value);
    }

//    public function setImageAttr($value, $data)
//    {
//        return $value ? strstr($value, '/upload/') : $value;
//    }

    public function getImageAttr($value, $data)
    {
        return deal_images($value);
    }

}