<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\CMMS\Events\CreatePart;


class CreatePartLis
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
    public function handle(CreatePart $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && company_setting('twilio_notification_is') == 'on' && !empty(company_setting('Twilio New Part')) && company_setting('Twilio New Part')  == true)
        {
            $request = $event->request;
            $part = $request->name;
            $company = User::find($event->parts->company_id);
            $to=\Auth::user()->mobile_no;

            if(!empty($part) && !empty($to)){
                $uArr = [
                    'part_name'=>$part,
                ];
                SendMsg::SendMsgs($to, $uArr , 'New Part');
            }
        }
    }
}
