<?php

namespace Workdo\Mailchimp\Listeners;
use Workdo\Account\Events\CreateCustomer;

class CreateCustomerLis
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
    public function handle(CreateCustomer $event)
    {
        if (module_is_active('Mailchimp')) {
            $customer = $event->customer;

            if (company_setting('mailchimp_is') == "on") {
                $notification =  \Workdo\Mailchimp\Entities\Mailchimp::where('action', 'New Customer')->first();
                $mailchip_data = \Workdo\Mailchimp\Entities\MailchimpModule::where('mailchimp_id', $notification->id)->first();

                if ($mailchip_data->status == 1 && !empty($mailchip_data->list_id)) {
                    $mailchimp = \Workdo\Mailchimp\Entities\MailchimpUtility::mailchimp_api_call();

                    if (!empty($mailchimp['api_key']) && !empty($mailchip_data->list_id)) {

                        try {
                            $response = $mailchimp['mailchimp']->lists->addListMember($mailchip_data->list_id, [
                                "email_address" => $customer->email,
                                "status" => "subscribed",
                                'merge_fields' => [
                                    'FNAME' => $customer->name,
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