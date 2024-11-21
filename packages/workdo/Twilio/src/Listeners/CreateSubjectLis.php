<?php

namespace Workdo\Twilio\Listeners;

use Workdo\School\Entities\Classroom;
use Workdo\School\Entities\SchoolStudent;
use Workdo\School\Events\CreateSubject;
use Workdo\Twilio\Entities\SendMsg;

class CreateSubjectLis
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
    public function handle(CreateSubject $event)
    {
        $subject = $event->subject;
        $class = Classroom::find($subject->class_id);
        $students = SchoolStudent::where('class_name', $class->id)->get();

        if (module_is_active('Twilio') && company_setting('twilio_notification_is') == 'on' && !empty(company_setting('Twilio New Subject')) && company_setting('Twilio New Subject') == true) {
            foreach ($students as $student) {
                if(!empty($student->contact))
                {
                    $uArr = [
                        'subject_name' => $subject->subject_name,
                        'class_name' => $class->class_name
                    ];
                    SendMsg::SendMsgs($student->contact , $uArr , 'New Subject');
                }
            }
        }
    }
}
