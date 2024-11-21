<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\ChildcareManagement\Events\CreateInquiry;

class CreateInquiryLis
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
    public function handle(CreateInquiry $event)
    {
        $inquiry = $event->inquiry;
        if (module_is_active('Twilio')  && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Inquiry')) && company_setting('Twilio New Inquiry')  == true) {

            if(!empty($inquiry) && !empty($inquiry->contact_number))
            {
                $uArr = [
                    'child_name' => $inquiry->child_first_name,
                    'parent_name' => $inquiry->parent_first_name
                ];
                SendMsg::SendMsgs($inquiry->contact_number, $uArr , 'New Inquiry');
            }
        }
    }
}
