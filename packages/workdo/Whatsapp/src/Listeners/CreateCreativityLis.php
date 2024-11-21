<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\InnovationCenter\Events\CreateCreativity;
use Workdo\InnovationCenter\Entities\Challenge;
use App\Models\User;

class CreateCreativityLis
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
    public function handle(CreateCreativity $event)
    {
        $creativity = $event->creativity;
        $challenge = Challenge::find($creativity->challenge);
        $user = User::find($creativity->created_by);

        if (module_is_active('Whatsapp')  && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Creativity')) && company_setting('Whatsapp New Creativity')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'name' => $creativity->creativity_name,
                    'challenge' => !empty($challenge) ? $challenge->name : '-',
                ];
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'New Creativity');
            }
            
        }
    }
}
