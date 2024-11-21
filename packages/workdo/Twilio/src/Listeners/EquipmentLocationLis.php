<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\FixEquipment\Events\CreateLocation;
use App\Models\User;

class EquipmentLocationLis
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
    public function handle(CreateLocation $event)
    {
        $location = $event->location;

        $user = User::find($location->created_by);

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Location')) && company_setting('Twilio New Location')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'location_name' => $location->location_name
                ];
                
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'New Location');
            }

        }
    }
}
