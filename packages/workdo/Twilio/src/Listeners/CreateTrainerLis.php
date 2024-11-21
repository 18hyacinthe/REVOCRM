<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Training\Events\CreateTrainer;


class CreateTrainerLis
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
    public function handle(CreateTrainer $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Trainer')) && company_setting('Twilio New Trainer')  == true)
        {
            $request = $event->request;
            $trainer = $event->trainer;
            if(!empty($request->contact)){
                $uArr = [
                    'branch_name' => $trainer->branches->name
                ];
                SendMsg::SendMsgs($request->contact, $uArr , 'New Trainer');
            }
        }
    }
}
