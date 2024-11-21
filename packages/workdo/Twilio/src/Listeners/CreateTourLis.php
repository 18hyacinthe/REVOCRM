<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\TourTravelManagement\Events\CreateTour;
use Workdo\Twilio\Entities\SendMsg;

class CreateTourLis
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
    public function handle(CreateTour $event)
    {
        $tour = $event->tour;
        $to = \Auth::user()->mobile_no;

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Tour')) && company_setting('Twilio New Tour')  == true) {

            if(!empty($tour) && !empty($to))
            {
                $uArr = [
                    'tour_name' => $tour->tour_name,
                    'days' => $tour->tour_days
                ];
                SendMsg::SendMsgs($to, $uArr , 'New Tour');
            }
        }
    }
}
