<?php

namespace Workdo\Twilio\Listeners;

use Workdo\Assets\Events\CreateAssets;
use Workdo\Twilio\Entities\SendMsg;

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

        if (module_is_active('Twilio') && company_setting('twilio_notification_is') == 'on' && !empty(company_setting('Twilio New Asset')) && company_setting('Twilio New Asset') == true) {

            if (!empty($to)) {
                $uArr = [
                    'name' => $assets->name,
                ];

                SendMsg::SendMsgs($to , $uArr, 'New Asset');
            }
        }
    }
}
