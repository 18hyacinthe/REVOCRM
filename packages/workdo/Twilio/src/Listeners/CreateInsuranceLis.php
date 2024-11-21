<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Fleet\Events\CreateInsurance;

class CreateInsuranceLis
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
    public function handle(CreateInsurance $event)
    {
        $insurance = $event->insurance;

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on'  && !empty(company_setting('Twilio New Insurance')) && company_setting('Twilio New Insurance')  == true) {
            
            $to = Auth::user()->mobile_no;
            if(!empty($insurance) && !empty($to))
            {
                $uArr = [
                    'insurance_provider' => $insurance->insurance_provider,
                ];
    
                SendMsg::SendMsgs($to,$uArr , 'New Insurance');
            }

        }
    }
}
