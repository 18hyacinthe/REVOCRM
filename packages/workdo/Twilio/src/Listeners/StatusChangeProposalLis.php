<?php

namespace Workdo\Twilio\Listeners;

use App\Models\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;

class StatusChangeProposalLis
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
    public function handle($event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio Proposal Status Updated')) && company_setting('Twilio Proposal Status Updated')  == true)
        {
            $proposal = $event->proposal;
            $user = \Workdo\Account\Entities\Customer::where('user_id',$proposal->customer_id)->first();
            $user->mobile_no = $user->contact;
            if(empty($user))
            {
                $user =User::where('id',$proposal->customer_id)->first();
            }

            if(!empty($user->mobile_no))
            {
                $uArr = [];
                SendMsg::SendMsgs($user->mobile_no , $uArr,'Proposal Status Updated');
            }
        }
    }
}
