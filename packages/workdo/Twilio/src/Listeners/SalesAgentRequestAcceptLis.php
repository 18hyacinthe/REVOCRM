<?php

namespace Workdo\Twilio\Listeners;

use Workdo\SalesAgent\Events\SalesAgentRequestAccept;
use Workdo\Twilio\Entities\SendMsg;
use App\Models\User;

class SalesAgentRequestAcceptLis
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
    public function handle(SalesAgentRequestAccept $event)
    {
        $program = $event->program;

        $users = User::whereIn('id', explode(',', $program->sales_agents_applicable))->get();

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on'  && !empty(company_setting('Twilio Sales Agent Request Accept')) && company_setting('Twilio Sales Agent Request Accept') == true) {

            foreach ($users as $user_no) {
                if (!empty($user_no->mobile_no)) {
                    $uArr = [];
                    SendMsg::SendMsgs($user_no->mobile_no , $uArr, 'Sales Agent Request Accept');
                }
            }

        }
    }
}
