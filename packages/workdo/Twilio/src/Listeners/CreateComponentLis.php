<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;
use Workdo\CMMS\Events\CreateComponent;
use Workdo\Twilio\Entities\SendMsg;

class CreateComponentLis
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
    public function handle(CreateComponent $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is') == 'on' && !empty(company_setting('Twilio New Component')) && company_setting('Twilio New Component')  == true)
        {
            $request = $event->request;
            $component = $request->name;
            $company = User::find($event->components->company_id);
            $to=\Auth::user()->mobile_no;

            if(!empty($component) && !empty($to)){
                $uArr = [
                    'component_name' => $component,
                ];
                
                SendMsg::SendMsgs($to, $uArr , 'New Component');
            }
        }
    }
}
