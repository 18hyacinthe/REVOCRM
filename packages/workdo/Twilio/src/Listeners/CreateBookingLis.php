<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;
use Workdo\Fleet\Entities\Booking;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Fleet\Events\CreateBooking;


class CreateBookingLis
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
    public function handle(CreateBooking $event)
    {

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Booking')) && company_setting('Twilio New Booking')  == true) {
            $request = $event->bookings;

            $book = Booking::find($request->id);
            $driver = \Workdo\Fleet\Entities\Driver::where('id', '=', $request->driver_name)->first();

            if (!empty($driver->phone)) {
                $uArr = [
                    'user_name' => $book->BookingUser->name
                ];
                SendMsg::SendMsgs($driver->phone, $uArr , 'New Booking');
            }
        }
    }
}
