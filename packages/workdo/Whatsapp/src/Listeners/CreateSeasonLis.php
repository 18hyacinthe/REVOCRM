<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\TourTravelManagement\Events\CreateSeason;

class CreateSeasonLis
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
    public function handle(CreateSeason $event)
    {
        $tourseason = $event->tourseason;
        $to = \Auth::user()->mobile_no;

        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Season')) && company_setting('Whatsapp New Season')  == true) {

            if(!empty($tourseason) && !empty($to))
            {
                $uArr = [
                    'season_name' => $tourseason->season_name,
                ];
                SendMsg::SendMsgs($to , $uArr , 'New Season');
            }


        }
    }
}
