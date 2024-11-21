<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Fleet\Events\CreateFuel;


class CreateFuelLis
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
    public function handle(CreateFuel $event)
    {
        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Fuel')) && company_setting('Twilio New Fuel')  == true) {

            $request = $event->request;
            $driver = \Workdo\Fleet\Entities\Driver::where('id', '=', $request->driver_name)->first();

            if (!empty($driver->phone)) {
                $uArr = [];
                SendMsg::SendMsgs($driver->phone, $uArr , 'New Fuel');
            }
        }
    }
}
