<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\CMMS\Entities\Part;
use Workdo\CMMS\Events\CreatePms;


class CreatePmsLis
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
    public function handle(CreatePms $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is') == 'on' && !empty(company_setting('Twilio New Pms')) && company_setting('Twilio New Pms')  == true)
        {
            $request = $event->request;
            $parts_item = Part::find($request->parts);
            $to=\Auth::user()->mobile_no;
            
            foreach ($parts_item as $item) {
                $part[] = $item['name'];
            }
            $parts = implode(',', $part);

            $company = User::find($event->pms->company_id);
            if(!empty($parts) && !empty($to)){

                $uArr = [
                    'part_name' => $parts,                    
                ];
                SendMsg::SendMsgs($to, $uArr , 'New Pms');
            }
        }
    }
}
