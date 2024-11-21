<?php

namespace Workdo\Twilio\Listeners;

use App\Events\CompanySettingMenuEvent;

class CompanySettingMenuListener
{
    /**
     * Handle the event.
     */
    public function handle(CompanySettingMenuEvent $event): void
    {
        $module = 'Twilio';
        $menu = $event->menu;
        $menu->add([
            'title' => 'Twilio',
            'name' => 'twilio',
            'order' => 540,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => '',
            'navigation'=>'twilio_sidenav',
            'module' => $module,
            'permission' => 'twilio manage'
        ]);
    }
}
