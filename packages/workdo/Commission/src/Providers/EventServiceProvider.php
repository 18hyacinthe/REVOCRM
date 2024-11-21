<?php

namespace Workdo\Commission\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as Provider;
use App\Events\CompanyMenuEvent;
use Workdo\Commission\Listeners\CompanyMenuListener;
use App\Events\CreateInvoice;
use Workdo\Commission\Listeners\CreateAgentInvoiceLis;
use Workdo\Commission\Listeners\CreateAgentSalesInvoiceLis;
use Workdo\Sales\Events\CreateSalesInvoiceItem;
use App\Events\UpdateInvoice;
use Workdo\Commission\Listeners\UpdateAgentInvoiceLis;
use Workdo\Commission\Listeners\UpdateAgentSalesInvoiceLis;
use Workdo\Sales\Events\UpdateSalesInvoiceItem;

class EventServiceProvider extends Provider
{
    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    protected $listen = [
        CompanyMenuEvent::class => [
            CompanyMenuListener::class,
        ],
        CreateInvoice::class => [
            CreateAgentInvoiceLis::class,
        ],
        CreateSalesInvoiceItem::class => [
            CreateAgentSalesInvoiceLis::class,
        ],
        UpdateInvoice::class => [
            UpdateAgentInvoiceLis::class,
        ],
        UpdateSalesInvoiceItem::class => [
            UpdateAgentSalesInvoiceLis::class,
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
