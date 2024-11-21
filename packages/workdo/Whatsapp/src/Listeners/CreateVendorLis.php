<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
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
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Vendor')) && company_setting('Whatsapp New Vendor')  == true)
        {
            $request = $event->request;
            if(!empty($request->contact)){
                $uArr = [];

                SendMsg::SendMsgs($request->contact, $uArr , 'New Vendor');
            }
        }
    }
}
