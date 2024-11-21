<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;
use Workdo\Whatsapp\Entities\SendMsg;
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
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Location')) && company_setting('Whatsapp New Location')  == true)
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
