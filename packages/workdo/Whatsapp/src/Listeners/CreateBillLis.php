<?php

namespace Workdo\Whatsapp\Listeners;

use App\Models\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Account\Events\CreateBill;

class CreateBillLis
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
    public function handle(CreateBill $event)
    {
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Bill')) && company_setting('Whatsapp New Bill')  == true)
        {
            $request = $event->request;
            $bill = $event->bill;
            $vendor = \Workdo\Account\Entities\Vender::find($request->vendor_id);
            if(!empty($vendor))
            {
                $vendor->contact = $vendor->contact;

            }
            else
            {
                $vendor = User::where('id',$request->vender_id)->first();
            }
            if(!empty($vendor->contact)){
                $uArr = [
                    'bill_id'=>\Workdo\Account\Entities\Bill::billNumberFormat($bill->bill_id),
                ];
                SendMsg::SendMsgs($vendor->contact, $uArr , 'New Bill');
            }
        }
    }
}
