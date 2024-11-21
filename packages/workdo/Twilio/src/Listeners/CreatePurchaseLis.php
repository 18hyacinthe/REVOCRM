<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use App\Models\Purchase;
use App\Events\CreatePurchase;


class CreatePurchaseLis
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
    public function handle(CreatePurchase $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Purchase')) && company_setting('Twilio New Purchase')  == true)
        {
            $request = $event->request;
            $purchase = $event->purchase;
            $Assign_user_phone = \Workdo\Account\Entities\Vender::where('user_id',$request->vender_id)->first();
            if(!empty($Assign_user_phone->contact))
            {
                $uArr = [
                    'purchase_id' => \App\Models\Purchase::purchaseNumberFormat($purchase->purchase_id),
                ];
                SendMsg::SendMsgs($Assign_user_phone->mobile_no , $uArr, 'New Purchase');
            }
        }
    }
}
