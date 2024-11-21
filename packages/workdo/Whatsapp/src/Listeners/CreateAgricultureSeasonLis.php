<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\AgricultureManagement\Events\CreateAgricultureSeason;
use Workdo\AgricultureManagement\Entities\AgricultureSeasonType;
use Illuminate\Support\Facades\Auth;


class CreateAgricultureSeasonLis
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
    public function handle(CreateAgricultureSeason $event)
    {
        $agricultureseason = $event->agricultureseason;

        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is') == 'on' && !empty(company_setting('Whatsapp New Agriculture Season')) && company_setting('Whatsapp New Agriculture Season')  == true) {

            $to = Auth::user()->mobile_no;
            if(!empty($agricultureseason) && !empty($to))
            {
            $season = AgricultureSeasonType::where('id',$agricultureseason->season)->where('workspace', getActiveWorkSpace())->where('created_by', creatorId())->first();

                $uArr = [
                    'season_name' => $agricultureseason->name,
                    'season' => $season->name,
                ];
                SendMsg::SendMsgs($to,$uArr , 'New Agriculture Season');
            }
        }
    }
}
