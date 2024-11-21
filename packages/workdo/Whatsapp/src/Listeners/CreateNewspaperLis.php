<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Newspaper\Events\CreateNewspaper;

class CreateNewspaperLis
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
    public function handle(CreateNewspaper $event)
    {
        $newspaper = $event->newspaper;
        $to = \Auth::user()->mobile_no;

        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Newspaper')) && company_setting('Whatsapp New Newspaper')  == true) {

            if(!empty($newspaper) && !empty($to))
            {
                $uArr = [
                    'newspaper_name' => $newspaper->name
                ];
                SendMsg::SendMsgs($to ,$uArr , 'New Newspaper');
            }


        }
    }
}
