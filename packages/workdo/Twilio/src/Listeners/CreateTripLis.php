<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Hrm\Events\CreateTrip;


class CreateTripLis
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
    public function handle(CreateTrip $event)
    {
        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Trip')) && company_setting('Twilio New Trip')  == true) {
            $request = $event->request;
            $employee = \Workdo\Hrm\Entities\Employee::where('user_id', '=', $request->employee_id)->first();
            if (!empty($employee->phone)) {
                $uArr = [
                    'purpose_of_visit' => $request->purpose_of_visit,
                    'place_of_visit' => $request->place_of_visit ,
                    'user_name' => $employee->name,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date
                ];
                SendMsg::SendMsgs($employee->phone, $uArr , 'New Trip');
            }
        }
    }
}
