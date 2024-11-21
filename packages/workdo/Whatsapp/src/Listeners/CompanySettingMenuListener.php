<?php

namespace Workdo\Whatsapp\Listeners;

use App\Events\CompanySettingMenuEvent;

class CompanySettingMenuListener
{
    /**
     * Handle the event.
     */
    public function handle(CompanySettingMenuEvent $event): void
    {
        $module = 'Whatsapp';
        $menu = $event->menu;
        $menu->add([
            'title' => 'Whatsapp',
            'name' => 'whatsapp',
            'order' => 550,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => '',
            'navigation' => 'whatsapp_sidenav',
            'module' => $module,
            'permission' => 'whatsapp manage'
        ]);
    }
}
