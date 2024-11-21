<?php

namespace Workdo\GoogleCaptcha\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as Provider;
use App\Events\SuperAdminSettingEvent;
use App\Events\SuperAdminSettingMenuEvent;
use Workdo\GoogleCaptcha\Events\VerifyReCaptchaToken;
use Workdo\GoogleCaptcha\Listeners\SuperAdminSettingListener;
use Workdo\GoogleCaptcha\Listeners\SuperAdminSettingMenuListener;
use Workdo\GoogleCaptcha\Listeners\VerifyReCaptchaTokenLis;

class EventServiceProvider extends Provider
{
    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    protected $listen = [
        SuperAdminSettingEvent::class => [
            SuperAdminSettingListener::class,
        ],
        SuperAdminSettingMenuEvent::class => [
            SuperAdminSettingMenuListener::class,
        ],
        VerifyReCaptchaToken::class => [
            VerifyReCaptchaTokenLis::class,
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
