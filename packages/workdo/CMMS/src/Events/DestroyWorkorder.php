<?php

namespace Workdo\CMMS\Events;

use Illuminate\Queue\SerializesModels;

class DestroyWorkorder
{
    use SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public $workorder;
    
    public function __construct($workorder)
    {
        $this->workorder = $workorder;
    }
}
