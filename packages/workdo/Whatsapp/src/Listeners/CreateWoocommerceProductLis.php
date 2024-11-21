<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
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

        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Product')) && company_setting('Whatsapp New Product')  == true) {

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
