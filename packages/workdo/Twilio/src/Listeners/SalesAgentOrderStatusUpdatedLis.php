<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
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

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio Update Order Status')) && company_setting('Twilio Update Order Status')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [];
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'Update Order Status');
            }


        }
    }
}
