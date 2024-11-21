<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Hrm\Events\CreateHolidays;


class CreateHolidayLis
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
    public function handle(CreateHolidays $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Holidays')) && company_setting('Twilio New Holidays')  == true)
        {
            $request = $event->request;
            $to = \Auth::user()->mobile_no;
            if(!empty($to)){

                $uArr = [
                    'name' => $request->occasion,
                    'start_date'=>$request->start_date,
                    'end_date' => $request->end_date
                ];
                SendMsg::SendMsgs($to, $uArr , 'New Holidays');
            }
        }
    }
}
