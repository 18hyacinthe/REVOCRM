<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Holidayz\Events\CreateHotel;

class CreateHotelLis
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
    public function handle(CreateHotel $event)
    {
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Hotel')) && company_setting('Whatsapp New Hotel')  == true)
        {
            $request = $event->request;
            if(!empty($request->contact)){
                $msg = __("New Hotel created by").' '.\Auth::user()->name.'.';
                SendMsg::SendMsgs($request->contact,$msg);
            }
        }
    }
}
