<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Account\Events\CreateRevenue;


class CreateRevenueLis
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
    public function handle(CreateRevenue $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Revenue')) && company_setting('Twilio New Revenue')  == true)
        {
            $request = $event->request;
            $customer = \Workdo\Account\Entities\Customer::find($request->customer_id);

            if(!empty($customer->contact)){
                $uArr = [
                    'amount' => currency_format_with_sym($request->amount),
                    'user_name' => $customer['name'],
                ];
                SendMsg::SendMsgs($customer->contact, $uArr , 'New Revenue');
            }
        }
    }
}
