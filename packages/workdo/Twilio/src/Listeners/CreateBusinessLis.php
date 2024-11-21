<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\VCard\Events\CreateBusiness;


class CreateBusinessLis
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
    public function handle(CreateBusiness $event)
    {
        if (module_is_active('Twilio') && company_setting('twilio_notification_is') == 'on' && !empty(company_setting('Twilio New Business')) && company_setting('Twilio New Business') == true) {
            $request = $event->request;
            $business = $event->business;
            $to = \Auth::user()->mobile_no;
            if (!empty($to)) {
                $uArr = [
                    'business_name' => $request->business_title
                ];
                SendMsg::SendMsgs($to, $uArr , 'New Business');
            }

        }
    }
}
