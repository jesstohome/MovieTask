<?php

namespace app\admin\model\agent;

use app\common\model\TimeModel;

class AgentStat extends TimeModel
{

    protected $name = "agent_stat";

    protected $deleteTime = "delete_time";

    
    public function agent()
    {
        return $this->belongsTo('\app\admin\model\agent\AgentSystemAdmin', 'agent_id', 'id');
    }

    

}