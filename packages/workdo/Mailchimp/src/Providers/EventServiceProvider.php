<?php

namespace Workdo\Mailchimp\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as Provider;
use App\Events\CompanyMenuEvent;
use App\Events\CompanySettingEvent;
use App\Events\CompanySettingMenuEvent;
use Workdo\Sales\Events\CreateSalesAccount;
use Workdo\Sales\Events\CreateContact;
use Workdo\Account\Events\CreateCustomer;
use Workdo\Lead\Events\DealAddEmail;
use Workdo\Hrm\Events\CreateEmployee;
use Workdo\Lead\Events\LeadAddEmail;
use Workdo\Lead\Events\CreateLead;
use Workdo\SupportTicket\Events\CreateTicket;
use Workdo\Account\Events\CreateVendor;
use App\Events\CreateUser;
use Workdo\Mailchimp\Listeners\CompanyMenuListener;
use Workdo\Mailchimp\Listeners\CompanySettingListener;
use Workdo\Mailchimp\Listeners\CompanySettingMenuListener;
use Workdo\Mailchimp\Listeners\CreateAccountLis;
use Workdo\Mailchimp\Listeners\CreateContactLis;
use Workdo\Mailchimp\Listeners\CreateCustomerLis;
use Workdo\Mailchimp\Listeners\CreateDealAdditionalLis;
use Workdo\Mailchimp\Listeners\CreateEmployeeLis;
use Workdo\Mailchimp\Listeners\CreateLeadAdditionalLis;
use Workdo\Mailchimp\Listeners\CreateLeadLis;
use Workdo\Mailchimp\Listeners\CreateTicketLis;
use Workdo\Mailchimp\Listeners\CreateUserLis;
use Workdo\Mailchimp\Listeners\CreateVendorLis;

class EventServiceProvider extends Provider
{
    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    protected $listen = [
        CompanySettingEvent::class => [
            CompanySettingListener::class,
        ],
        CompanySettingMenuEvent::class => [
            CompanySettingMenuListener::class,
        ],
        CreateSalesAccount::class => [
            CreateAccountLis::class,
        ],
        CreateContact::class => [
            CreateContactLis::class,
        ],
        CreateCustomer::class => [
            CreateCustomerLis::class,
        ],
        DealAddEmail::class => [
            CreateDealAdditionalLis::class,
        ],
        CreateEmployee::class => [
            CreateEmployeeLis::class,
        ],
        LeadAddEmail::class => [
            CreateLeadAdditionalLis::class,
        ],
        CreateLead::class => [
            CreateLeadLis::class,
        ],
        CreateTicket::class => [
            CreateTicketLis::class,
        ],
        CreateUser::class => [
            CreateUserLis::class,
        ],
        CreateVendor::class => [
            CreateVendorLis::class,
        ],
    ];

    /**
     * Get the listener directories that should be used to discover events.
     *
     * @return array
     */
    protected function discoverEventsWithin()
    {
        return [
            __DIR__ . '/../Listeners',
        ];
    }
}
