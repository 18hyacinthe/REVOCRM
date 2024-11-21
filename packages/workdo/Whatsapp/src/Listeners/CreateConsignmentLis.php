<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\ConsignmentManagement\Events\CreateConsignment;

class CreateConsignmentLis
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
    public function handle(CreateConsignment $event)
    {
        $consignment = $event->consignment;
        $to = \Auth::user()->mobile_no;

        if (module_is_active('Whatsapp')  && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Consignment')) && company_setting('Whatsapp New Consignment')  == true) {

            if(!empty($to))
            {
                $uArr = [
                    'consignment_name' => $consignment->title,
                    'commission' => $consignment->commission
                ];
                SendMsg::SendMsgs($to , $uArr , 'New Consignment');
            }
        }
    }
}
