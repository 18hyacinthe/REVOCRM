<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\School\Events\CreateAdmission;

class CreateAdmissionLis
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
    public function handle(CreateAdmission $event)
    {
        $admission = $event->admission;
        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Addmissions')) && company_setting('Twilio New Addmissions')  == true) {

            if(!empty($admission) && !empty($admission->phone))
            {
                $uArr = [
                    'student_name' => $admission->student_name
                ];
                SendMsg::SendMsgs($admission->phone , $uArr , 'New Addmissions');
            }
        }
    }
}
