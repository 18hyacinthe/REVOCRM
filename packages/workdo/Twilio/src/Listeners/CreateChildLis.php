<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\ChildcareManagement\Events\CreateChild;

class CreateChildLis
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
    public function handle(CreateChild $event)
    {
        $child = $event->child;
        $to = \Auth::user()->mobile_no;

        if (module_is_active('Twilio')  && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Child')) && company_setting('Twilio New Child')  == true) {

            if(!empty($to))
            {
                $uArr = [
                    'child_name' => $child->first_name . ' ' .  $child->last_name
                ];
                SendMsg::SendMsgs($to, $uArr , 'New Child');
            }
        }
    }
}
