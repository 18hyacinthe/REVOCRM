<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Hrm\Events\CreateAnnouncement;

class CreateAnnouncementLis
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
    public function handle(CreateAnnouncement $event)
    {
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Announcement')) && company_setting('Whatsapp New Announcement')  == true)
        {
            $request = $event->request;
            $announcement = $event->announcement;
            $branch = \Workdo\Hrm\Entities\Branch::where('id', '=', $request->branch_id)->first();
            $employee = \Workdo\Hrm\Entities\Employee::whereIn('id', $request->employee_id)->get();

            if(empty($branch)){
                $branchs = \Workdo\Hrm\Entities\Branch::where('workspace',getActiveWorkSpace())->where('created_by',$announcement->created_by)->get()->pluck('name');
                $branchs_detail = [];
                if (count($branchs) > 0) {
                    foreach ($branchs as $datasand) {
                        $branchs_detail[] = $datasand;
                    }
                }
            $branch = implode(',', $branchs_detail);
            }
            if(count($employee) == 0){
                $employee = \Workdo\Hrm\Entities\Employee::where('workspace',getActiveWorkSpace())->where('created_by',$announcement->created_by)->get();
            }

            foreach($employee as $emp){
                if(!empty($emp->phone)){
                    $uArr = [
                        'announcement_name' => $request->title,
                        'branch_name' => $branch->name ?? $branch,
                        'start_date' => $request->start_date,
                        'end_date' => $request->end_date
                    ];
                    SendMsg::SendMsgs($emp->phone, $uArr , 'New Announcement');
                }
            }
        }
    }
}
