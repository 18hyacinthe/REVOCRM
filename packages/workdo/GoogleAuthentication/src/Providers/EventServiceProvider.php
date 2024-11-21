<?php

namespace Workdo\GoogleAuthentication\Providers;

use App\Events\CancelSubscription;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as Provider;
use Workdo\GoogleAuthentication\Listeners\CancelSubscriptionListener;

class EventServiceProvider extends Provider
{
    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    protected $listen = [
        CancelSubscription::class =>[
            CancelSubscriptionListener::class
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
