<?php

namespace app\exception;

use app\common\controller\Api;

class IgnoreException extends Exception
{
    public function __construct($msg = '')
    {
        parent::__construct($msg, self::IGNORE);
    }
}
