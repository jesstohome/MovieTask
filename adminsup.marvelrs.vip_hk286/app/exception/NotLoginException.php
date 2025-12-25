<?php

namespace app\exception;

use app\common\controller\Api;

class NotLoginException extends Exception
{
    public function __construct($msg = '您未登录')
    {
        parent::__construct($msg, self::NOT_LOGIN);
    }
}
