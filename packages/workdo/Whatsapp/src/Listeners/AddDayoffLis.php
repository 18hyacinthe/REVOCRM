<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Rotas\Events\AddDayoff;
use Workdo\Whatsapp\Entities\SendMsg;

class AddDayoffLis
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
    public function handle(AddDayoff $event)
    {
        $profile = $event->profile;
        $add_dayoff = $event->request;
        $date = $add_dayoff->date;
        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on'
         && !empty(company_setting('Days Off')) && company_setting('Days Off')  == true)
        {
            if (!empty($profile->phone)) {
                $uArr = [
                    'date' => $date
                ];
                SendMsg::SendMsgs($profile->phone, $uArr , 'Days Off');
            }
        }
    }
}
