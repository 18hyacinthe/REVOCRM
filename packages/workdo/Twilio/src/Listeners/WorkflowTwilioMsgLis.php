<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Workflow\Events\WorkflowTwilioMsg;


class WorkflowTwilioMsgLis
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(WorkflowTwilioMsg $event)
    {
        $msg = $event->msg;
        $setting = $event->setting;

        SendMsg::SendWorkflowMsgs($msg,$setting);
    }
}
