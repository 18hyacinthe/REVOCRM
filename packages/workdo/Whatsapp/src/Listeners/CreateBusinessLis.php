<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;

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
         if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Business')) && company_setting('Whatsapp New Business') == true) {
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
