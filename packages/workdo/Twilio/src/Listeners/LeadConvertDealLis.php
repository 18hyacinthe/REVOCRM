<?php

namespace Workdo\Twilio\Listeners;

use App\Models\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Lead\Events\LeadConvertDeal;


class LeadConvertDealLis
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
    public function handle(LeadConvertDeal $event)
    {
        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio Lead to Deal Conversion')) && company_setting('Twilio Lead to Deal Conversion')  == true) {
            $lead = $event->lead;
            $Assign_user_phone = User::where('id', $lead->user_id)->first();
            if ($Assign_user_phone->mobile_no)
            {
                $uArr = [
                    'name' => $lead->name
                ];
                SendMsg::SendMsgs($Assign_user_phone->mobile_no, $uArr , 'Lead to Deal Conversion');
            }
        }
    }
}
