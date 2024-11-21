<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\School\Events\CreateSchoolEmployee;

class CreateSchoolEmployeeLis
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
    public function handle(CreateSchoolEmployee $event)
    {
        $employee = $event->employee;
        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Teacher')) && company_setting('Twilio New Teacher')  == true) {

            if(!empty($employee) && !empty($employee->phone))
            {
                $uArr = [
                    'teacher_name' => $employee->name
                ];
                SendMsg::SendMsgs($employee->phone , $uArr , 'New Teacher');
            }
        }
    }
}
