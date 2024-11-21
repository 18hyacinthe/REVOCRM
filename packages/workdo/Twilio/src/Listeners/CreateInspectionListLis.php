<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\VehicleInspectionManagement\Events\CreateInspectionList;

class CreateInspectionListLis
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
     * Handle the event.ac
     *
     * @param  object  $event
     * @return void
     */
    public function handle(CreateInspectionList $event)
    {
        $inspectionList = $event->inspectionList;
        $to = \Auth::user()->mobile_no;

        if (module_is_active('Twilio')  && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Inspection List')) && company_setting('Twilio New Inspection List')  == true) {
            if(!empty($inspectionList) && !empty($to))
            {
                $uArr = [
                    'name' => $inspectionList->name,
                    'hours' => $inspectionList->period
                ];
                SendMsg::SendMsgs($to , $uArr , 'New Inspection List');
            }
        }
    }
}
