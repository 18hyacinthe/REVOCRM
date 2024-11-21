<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Recruitment\Events\CreateJobApplication;


class CreateJobApplicationLis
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
    public function handle(CreateJobApplication $event)
    {
        $job = $event->job;
        if(module_is_active('Twilio') && company_setting('twilio_notification_is',$job->created_by,$job->workspace)=='on' && !empty(company_setting('Twilio New Job Application',$job->created_by,$job->workspace)) && company_setting('Twilio New Job Application',$job->created_by,$job->workspace)  == true)
        {
            $request = $event->request;
            if(!empty($request->phone)){
            $uArr = [
                'user_name' => $request->name,
                'job_name' => $job->jobs->title
            ];
            SendMsg::SendMsgs($request->phone, $uArr, 'New Job Application',$job->created_by,$job->workspace);
            }
        }
    }
}
