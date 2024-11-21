<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Newspaper\Events\CreateNewspaperJournalist;

class CreateNewspaperJournalistLis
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
    public function handle(CreateNewspaperJournalist $event)
    {
        $user = $event->user;
        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Journalist')) && company_setting('Whatsapp New Journalist')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'journalist_name' => $user->name
                ];
                SendMsg::SendMsgs($user->mobile_no, $uArr , 'New Journalist');
            }


        }
    }
}
