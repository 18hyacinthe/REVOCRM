<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Timesheet\Events\CreateTimesheet;
use App\Models\User;

class CreateTimesheetLis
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
    public function handle(CreateTimesheet $event)
    {
        $timesheet = $event->timesheet;
        $user = User::find($timesheet->created_by);

        if (module_is_active('Whatsapp')  && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Timesheet')) && company_setting('Whatsapp New Timesheet')  == true) {

            if(!empty($timesheet) && !empty($user) && !empty($user->mobile_no))
            {
                $uArr = [
                    'user_name' => $user->name,
                    'type' => $timesheet->type,                
                ];
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'New Timesheet');
            }            
        }
    }
}
