<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\CallHub\Events\CallhubTwilioMsg;



class CreateCallhubLis
{

    public function __construct()
    {
        //
    }
    public function handle(CallhubTwilioMsg $event)
    {
        $message = $event->message;
        $phoneNumber = $event->phoneNumber;
        SendMsg::SendCallhubMsgs($message,$phoneNumber);
    }
}
