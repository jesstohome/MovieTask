<?php
namespace app\exception;

use think\exception\HttpResponseException;
use think\facade\Exception as Base;
use think\Response;

class Exception
{
    protected $msg = '异常消息';
    protected $code = 0;
    const NOT_FOUND = 404;
    const NOT_LOGIN = 401;
    const NOT_AUTHORIZE = 403;
    const IGNORE = 9999;
    public function __construct($msg, $code = 0, $status_code = 200)
    {
        $this->msg = $msg;
        $this->code = 0; // $code >= 1000 || $code < 200 ? 200 : $code;
//        $this->code = $code;
        $this->send($status_code);
    }
    protected function send($code = 200)
    {
        $header = [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET,POST,PUT,PATCH,DELETE',
            'Access-Control-Allow-Headers' => 'Content-Type',
            'Access-Control-Max-Age' => 86400
        ];
        $data = [
            'code' => $this->code,
            'msg' => $this->msg,
            'data' => null,
            'time' => time(),
        ];
//        Response::create($data, 'json', $code, $header)->send();
        $response = Response::create($data, 'json', $code)->header($header);
        throw new HttpResponseException($response);
        die;
    }
}
