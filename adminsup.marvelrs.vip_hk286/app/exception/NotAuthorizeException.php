<?php

namespace app\exception;

use app\common\controller\Api;

class NotAuthorizeException extends Exception
{
    public function __construct($msg = '没有权限')
    {
        parent::__construct($msg, self::NOT_AUTHORIZE);
    }
}
