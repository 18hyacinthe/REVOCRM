<?php

namespace Workdo\Whatsapp\Listeners;

use App\Models\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;

class CreatePaymentInvoiceLis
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
    public function handle($event)
    {
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp Invoice Status Updated')) && company_setting('Whatsapp Invoice Status Updated')  == true)
        {
            $invoice = $event->invoice;
            $customer = \Workdo\Account\Entities\Customer::where('user_id',$invoice->user_id)->first();
            if(!empty($customer))
            {
                $customer->mobile_no = $customer->contact;
            }
            if(empty($customer))
            {
                $customer =User::where('id',$invoice->user_id)->first();
            }
            if(!empty($customer->mobile_no)){
                $uArr = [];
                SendMsg::SendMsgs($customer->mobile_no ,$uArr , 'Invoice Status Updated');
            }
        }
    }
}
