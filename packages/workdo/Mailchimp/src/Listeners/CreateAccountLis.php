<?php

namespace Workdo\Mailchimp\Listeners;
use Workdo\Sales\Events\CreateSalesAccount;

class CreateAccountLis
{
    /**
     * Create the event listener.
     *
     * @return void
     */

    public function handle(CreateSalesAccount $event)
    {
        if (module_is_active('Mailchimp')) {
            $account = $event->salesaccount;

            if (company_setting('mailchimp_is') == "on") {
                $notification =  \Workdo\Mailchimp\Entities\Mailchimp::where('action', 'New Account')->first();
                $mailchip_data = \Workdo\Mailchimp\Entities\MailchimpModule::where('mailchimp_id', $notification->id)->first();

                if ($mailchip_data->status == 1 && !empty($mailchip_data->list_id)) {
                    $mailchimp = \Workdo\Mailchimp\Entities\MailchimpUtility::mailchimp_api_call();

                    if (!empty($mailchimp['api_key']) && !empty($mailchip_data->list_id)) {

                        try {
                            $response = $mailchimp['mailchimp']->lists->addListMember($mailchip_data->list_id, [
                                "email_address" => $account->email,
                                "status" => "subscribed",
                                'merge_fields' => [
                                    'FNAME' => $account->name,
                                ],
                            ]);
                        } catch (\Exception $e) {
                        }
                    } else {
                        return false;
                    }
                }
            }
        }
    }
}
