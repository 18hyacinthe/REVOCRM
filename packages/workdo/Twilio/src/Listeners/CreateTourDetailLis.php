<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\TourTravelManagement\Events\CreateTourDetail;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\TourTravelManagement\Entities\Tour;

class CreateTourDetailLis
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
    public function handle(CreateTourDetail $event)
    {
        $tour = $event->tour;
        $tourName = Tour::find($tour->tour_id);
        $to =\Auth::user()->mobile_no;

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Tour Detail')) && company_setting('Twilio New Tour Detail')  == true) {

            if(!empty($tour) && !empty($to))
            {
                $uArr = [
                    'tour_name' => $tourName->tour_name
                ];
                SendMsg::SendMsgs($to, $uArr , 'New Tour Detail');
            }


        }
    }
}
