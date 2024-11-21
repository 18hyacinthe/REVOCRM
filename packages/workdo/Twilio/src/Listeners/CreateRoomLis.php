<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Holidayz\Events\CreateRoom;
use Workdo\Twilio\Entities\SendMsg;
use App\Models\User;

class CreateRoomLis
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
    public function handle(CreateRoom $event)
    {
        
        $room = ($event->room);
        $user = User::find($room->created_by);

        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Room')) && company_setting('Twilio New Room')  == true)
        {
            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'user_name' => $user->name,
                    'name' => $room->room_type,
                    'price' => currency_format_with_sym($room->final_price),
                ];
                SendMsg::SendMsgs($user->mobile_no , $uArr, 'New Room');
            }
        }

    }
}
