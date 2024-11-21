<?php

namespace Workdo\CMMS\Events;

use Illuminate\Queue\SerializesModels;

class CreateLocation
{
    use SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public $request;
    public $location;

    public function __construct($request ,$location)
    {
        $this->request = $request;
        $this->location = $location;
    }
}
