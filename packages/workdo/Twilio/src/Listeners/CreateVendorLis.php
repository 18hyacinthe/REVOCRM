<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Account\Events\CreateVendor;


class CreateVendorLis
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
    public function handle(CreateVendor $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Vendor')) && company_setting('Twilio New Vendor')  == true)
        {
            $request = $event->request;
            if(!empty($request->contact)){

                $uArr = [];

                SendMsg::SendMsgs($request->contact, $uArr , 'New Vendor');
            }
        }
    }
}
