<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Hrm\Events\LeaveStatus;


class LeaveStatusLis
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
    public function handle(LeaveStatus $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Leave Approve/Reject')) && company_setting('Leave Approve/Reject')  == true)
        {
            $leave = $event->leave;
            $employee = \Workdo\Hrm\Entities\Employee::where('id', '=', $leave->employee_id)->first();
            if(!empty($employee->phone)){

                $uArr = [
                    'status' => $leave->status
                ];
                SendMsg::SendMsgs($employee->phone, $uArr , 'Leave Approve/Reject');
            }
        }
    }
}
