<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\AgricultureManagement\Events\CreateAgricultureCultivation;
use Workdo\AgricultureManagement\Entities\AgricultureUser;

class CreateAgricultureCultivationLis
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
    public function handle(CreateAgricultureCultivation $event)
    {
        $agriculturecultivation = $event->agriculturecultivation;

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Agriculture Cultivation')) && company_setting('Twilio New Agriculture Cultivation')  == true) {

            $farmer = AgricultureUser::where('id' , $agriculturecultivation->farmer)->where('workspace', getActiveWorkSpace())->where('created_by', creatorId())->first();
            $farmer = AgricultureUser::where('id' , $agriculturecultivation->farmer)->where('workspace', getActiveWorkSpace())->where('created_by', creatorId())->first();
            
            $to =$farmer->phone;
            if(!empty($agriculturecultivation) && !empty($to))
            {                
                $uArr = [
                    'cultivation_name' => $agriculturecultivation->name,
                    'farmer_name' => $farmer->name,
                ];
                SendMsg::SendMsgs($to,$uArr , 'New Agriculture Cultivation');
            }
        }
    }
}
