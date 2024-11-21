<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Holidayz\Events\ChangeHotelTheme;
use Workdo\Whatsapp\Entities\SendMsg;
use App\Models\User;

class ChangeHotelThemeLis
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
    public function handle(ChangeHotelTheme $event)
    {
        
        $hotel = ($event->hotel);
        
        $user = User::where('id',$hotel->created_by)->first();

        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp Change Hotel Theme')) && company_setting('Whatsapp Change Hotel Theme')  == true)
        {
            if(!empty($user->mobile_no))
            {
                $uArr = [];
                SendMsg::SendMsgs($user->mobile_no , $uArr, 'Change Hotel Theme');
            }
        }

    }
}
