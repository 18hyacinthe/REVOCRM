<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\SalesAgent\Events\SalesAgentCreate;
use App\Models\User;
use Workdo\SalesAgent\Entities\Customer;

class SalesAgentCreateLis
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
    public function handle(SalesAgentCreate $event)
    {
        $salesagent = $event->salesagent;

        $user = User::find($salesagent->created_by);
        $customer = Customer::where('customer_id', $salesagent->customer_id)->first();

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Sales Agent')) && company_setting('Twilio New Sales Agent')  == true) {

            if(!empty($user) && !empty($customer->contact))
            {
                $uArr = [
                    'name' => $customer->name,
                    'user_name' => $user->name
                ];
                SendMsg::SendMsgs($customer->contact , $uArr , 'New Sales Agent');
            }


        }
    }
}
