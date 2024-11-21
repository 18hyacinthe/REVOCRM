<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\SalesAgent\Events\SalesAgentOrderCreate;
use App\Models\User;

class SalesAgentOrderCreateLis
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
    public function handle(SalesAgentOrderCreate $event)
    {
        $order = $event->order;
        $user = User::find($order->user_id);

        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Sales Agent Order')) && company_setting('Whatsapp New Sales Agent Order')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'order_number' => \Workdo\SalesAgent\Entities\SalesAgent::purchaseOrderNumberFormat($order->purchaseOrder_id),
                    'user_name' => $user->name
                ];
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'New Sales Agent Order');
            }


        }
    }
}
