<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\WordpressWoocommerce\Events\CreateWoocommerceProduct;
use App\Models\User;

class CreateWoocommerceProductLis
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
    public function handle(CreateWoocommerceProduct $event)
    {
        $product = $event->request;

        $userProduct = $event->Product;
        $user = User::find($userProduct->created_by);

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Product')) && company_setting('Twilio New Product')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'name' => $product['name']
                ];
                SendMsg::SendMsgs($user->mobile_no,  $uArr , 'New Product');
            }


        }
    }
}
