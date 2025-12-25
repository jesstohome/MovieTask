<?php

namespace app\exception;

use app\common\controller\Api;

class NotFoundException extends Exception
{
    public function __construct($msg = '请求的资源不存在')
    {
        parent::__construct($msg, self::NOT_FOUND);
    }
}
