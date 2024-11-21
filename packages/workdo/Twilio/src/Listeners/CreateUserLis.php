<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Events\CreateUser;
use Workdo\Twilio\Entities\SendMsg;

class CreateUserLis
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
    public function handle(CreateUser $event)
    {
        $user = $event->user;
        if (module_is_active('Twilio')  && company_setting('twilio_notification_is' , $event->user->company_id) == 'on'  && !empty(company_setting('Twilio Create User')) && company_setting('Twilio Create User') == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'user_name' => $user->name,
                ];
                $to = $user->mobile_no;

                SendMsg::SendMsgs($to , $uArr , 'Create User');
            }
        }
    }
}
