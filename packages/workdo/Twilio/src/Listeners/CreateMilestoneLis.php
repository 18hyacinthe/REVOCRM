<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Taskly\Events\CreateMilestone;

class CreateMilestoneLis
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
    public function handle(CreateMilestone $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Milestone')) && company_setting('Twilio New Milestone')  == true)
        $to = Auth::user()->mobile_no;
        {
            if(!empty($to))
            {
                $uArr = [];

                SendMsg::SendMsgs($to ,$uArr, 'New Milestone');
            }

        }
    }
}
