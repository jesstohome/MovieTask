<?php

namespace app\index\controller;

class Error
{
    public function __call($method, $args)
    {
        return 'error request!';
    }

    public function _empty($name)
    {
        echo $name;exit();
        return $this->showCity($name);
    }

    public function index()
    {

        return $this->view->fetch();
    }

}
