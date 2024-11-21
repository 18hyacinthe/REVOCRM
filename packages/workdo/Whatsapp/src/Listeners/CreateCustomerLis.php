<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Account\Events\CreateCustomer;
use Workdo\Whatsapp\Entities\SendMsg;

class CreateCustomerLis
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
    public function handle(CreateCustomer $event)
    {
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Customer')) && company_setting('Whatsapp New Customer')  == true)
        {
            $request = $event->request;
            if(!empty($request->contact)){
                $uArr = [];
                SendMsg::SendMsgs($request->contact, $uArr , 'New Customer');
            }
        }
    }
}
