<?php

namespace Workdo\Whatsapp\Listeners;

use Workdo\Assets\Events\CreateAssets;
use Workdo\Whatsapp\Entities\SendMsg;

class CreateAssetsLis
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
    public function handle(CreateAssets $event)
    {
        $assets = $event->assets;
        $to = \Auth::user()->mobile_no;

        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is') == 'on' && !empty(company_setting('Whatsapp New Asset')) && company_setting('Whatsapp New Asset') == true) {

            if (!empty($to)) {
                $uArr = [
                    'name' => $assets->name,
                ];

                SendMsg::SendMsgs($to , $uArr, 'New Asset');
            }
        }
    }
}
