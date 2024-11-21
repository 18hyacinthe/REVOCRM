<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\VisitorManagement\Events\CreateVisitReason;
use App\Models\User;

class CreateVisitReasonLis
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
    public function handle(CreateVisitReason $event)
    {
        $visitorReason = $event->visitorReason;

        $user = User::find($visitorReason->created_by);

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Visit Reason')) && company_setting('Twilio New Visit Reason')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'name' => $visitorReason->reason
                ];
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'New Visit Reason');
            }

        }
    }
}
