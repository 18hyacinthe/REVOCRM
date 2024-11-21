<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Holidayz\Events\StatusChangeRoomBooking;

class StatusChangeRoomBookingLis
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
    public function handle(StatusChangeRoomBooking $event)
    {
        $booking = $event->booking;
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp Room Booking Invoice Status Updated')) && company_setting('Whatsapp Room Booking Invoice Status Updated')  == true)
        {
            if(!empty($booking->user_id) && $booking->user_id != 0)
            {
                $customer = \Workdo\Holidayz\Entities\HotelCustomer::where('id',$booking->user_id)->first();
            }else{
                $guest_phone = $booking->phone;
            }

            if(!empty($customer->mobile_phone))
            {
                $msg = __(" Room Booking Invoice Status Updated by "). \Auth::user()->name.'.'; //$customer->name
                SendMsg::SendMsgs($customer->mobile_phone,$msg);
            }else{
                $msg = __(" Room Booking Invoice Status Updated by "). \Auth::user()->name.'.'; //$booking->first_name
                SendMsg::SendMsgs($guest_phone,$msg);
            }
        }
    }
}
