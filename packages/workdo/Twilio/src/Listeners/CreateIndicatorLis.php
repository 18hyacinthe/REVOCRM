<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Performance\Events\CreateIndicator;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Hrm\Entities\Branch;
use App\Models\User;

class CreateIndicatorLis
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
    public function handle(CreateIndicator $event)
    {
        $indicator = $event->indicator;
        $branch = Branch::find($indicator->branch);
        $user = User::find($branch->created_by);

        if (module_is_active('Twilio')  && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Indicator')) && company_setting('Twilio New Indicator')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'branch_name' => !empty($branch) ? $branch->name : '-'
                ];
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'New Indicator');
            }

        }
    }
}
