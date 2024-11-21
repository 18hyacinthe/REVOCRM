<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\AgricultureManagement\Events\CreateAgricultureCrop;
use Illuminate\Support\Facades\Auth;

class CreateAgricultureCropLis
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
    public function handle(CreateAgricultureCrop $event)
    {
        $agriculturecrop = $event->agriculturecrop;
        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Agriculture Crop')) && company_setting('Twilio New Agriculture Crop')  == true) {

            $to = Auth::user()->mobile_no;
            if(!empty($agriculturecrop) && !empty($to))
            {
                $uArr = [
                    'crop_name' => $agriculturecrop->name,
                ];
                SendMsg::SendMsgs($to,$uArr , 'New Agriculture Crop');
            }
        }
    }
}
