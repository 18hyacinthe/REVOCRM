<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\ConsignmentManagement\Events\CreateProduct;

class CreateProductLis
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
    public function handle(CreateProduct $event)
    {
        $product = $event->product;
        $to = \Auth::user()->mobile_no;

        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Consignment Product')) && company_setting('Whatsapp New Consignment Product')  == true) {

            if(!empty($product) && !empty($to))
            {
                $uArr = [
                    'product_name' => $product->name
                ];
                SendMsg::SendMsgs($to , $uArr , 'New Consignment Product');
            }
        }
    }
}
