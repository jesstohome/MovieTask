<?php

namespace app\agent\model;


use app\common\model\TimeModel;

class SystemLog extends TimeModel
{
    protected $name = 'agent_system_log';
    public function __construct(array $data = [])
    {
        parent::__construct($data);
        $this->name = 'system_log_' . date('Ym');
    }

    public function setMonth($month)
    {
        $this->name = 'system_log_' . $month;
        return $this;
    }

    public function admin()
    {
        return $this->belongsTo('app\agent\model\SystemAdmin', 'admin_id', 'id');
    }


}