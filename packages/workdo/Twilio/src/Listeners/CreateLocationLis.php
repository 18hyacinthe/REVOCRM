<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\CMMS\Events\CreateLocation;


class CreateLocationLis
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
        if(module_is_active('Twilio') && company_setting('twilio_notification_is') == 'on' && !empty(company_setting('Twilio New Location')) && company_setting('Twilio New Location')  == true)
        {
            $request = $event->request;
            $location = $request->name;
            $company = User::find($event->location->company_id);
            $to=\Auth::user()->mobile_no;

            if(!empty($location) && !empty($to)){
                $uArr = [
                    'location_name' => $location,
                ];
                SendMsg::SendMsgs($to, $uArr , 'New Location');
            }
        }
    }
}
