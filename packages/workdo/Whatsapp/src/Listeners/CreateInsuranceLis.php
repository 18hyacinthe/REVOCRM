<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;
use Workdo\Whatsapp\Entities\SendMsg;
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

        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is') == 'on' && !empty(company_setting('Whatsapp New Insurance')) && company_setting('Whatsapp New Insurance')  == true) {
            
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
