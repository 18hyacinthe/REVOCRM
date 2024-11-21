<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\SalesAgent\Events\SalesAgentOrderStatusUpdated;
use App\Models\User;

class SalesAgentOrderStatusUpdatedLis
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
    public function handle(SalesAgentOrderStatusUpdated $event)
    {
        $order = $event->order;

        $user = User::find($order->user_id);

        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp Update Order Status')) && company_setting('Whatsapp Update Order Status')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [];
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'Update Order Status');
            }


        }
    }
}
