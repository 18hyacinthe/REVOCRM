<?php

namespace Workdo\Whatsapp\Listeners;

use App\Models\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Hrm\Events\CreateCompanyPolicy;

class CreateCompanyPolicyLis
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
    public function handle(CreateCompanyPolicy $event)
    {
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Company Policy')) && company_setting('Whatsapp New Company Policy')  == true)
        {
            $request = $event->request;
            $policy = $event->policy;
            $to=\Auth::user()->mobile_no;
            $branch = \Workdo\Hrm\Entities\Branch::find($request->branch);
            $user = \Workdo\Hrm\Entities\Employee::where('created_by',$to->id)->where('branch_id',$branch->id)->get();
            foreach($user as $emp){
                if(!empty($emp->phone)){
                    $uArr = [
                        'name' => $request->title,
                        'branch_name' => $policy->branches->name
                    ];
                    SendMsg::SendMsgs($to, $uArr , 'New Company Policy');
                }
            }
        }
    }
}
