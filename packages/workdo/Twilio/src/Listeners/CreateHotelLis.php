<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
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
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Hotel')) && company_setting('Twilio New Hotel')  == true)
        {
            $request = $event->request;
            if(!empty($request->contact)){
                $msg = __("New Hotel created by").' '.\Auth::user()->name.'.';
                SendMsg::SendMsgs($request->contact,$msg);
            }
        }
    }
}
