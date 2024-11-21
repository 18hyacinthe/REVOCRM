<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\VehicleInspectionManagement\Events\CreateInspectionVehicle;

class CreateInspectionVehicleLis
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
    public function handle(CreateInspectionVehicle $event)
    {
        $inspectionVehicle = $event->inspectionVehicle;
        $to = \Auth::user()->mobile_no;

        if (module_is_active('Twilio')  && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Inspection Vehicle')) && company_setting('Twilio New Inspection Vehicle')  == true) {

            if(!empty($to))
            {
                $uArr = [
                    'vehicle_name' => $inspectionVehicle->model
                ];
                SendMsg::SendMsgs($to, $uArr , 'New Inspection Vehicle');    
            }
            
        }
    }
}
