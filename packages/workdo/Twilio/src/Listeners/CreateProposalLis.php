<?php

namespace Workdo\Twilio\Listeners;

use App\Models\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use App\Events\CreateProposal;


class CreateProposalLis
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
    public function handle(CreateProposal $event)
    {
        if(module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Proposal')) && company_setting('Twilio New Proposal')  == true)
        {
            $request = $event->request;
            $user = \Workdo\Account\Entities\Customer::where('user_id',$request->customer_id)->first();
            $user->mobile_no = $user->contact;
            if(empty($user))
            {
                $user =User::where('id',$request->customer_id)->first();
            }
            if(!empty($user->mobile_no)){
                $uArr = [];
                SendMsg::SendMsgs($user->mobile_no, $uArr , 'New Proposal');
            }
        }
    }
}
