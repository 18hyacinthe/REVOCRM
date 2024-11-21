<?php

namespace Workdo\Plaid\Listeners;

use App\Events\CompanySettingMenuEvent;

class CompanySettingMenuListener
{
    /**
     * Handle the event.
     */
    public function handle(CompanySettingMenuEvent $event): void
    {
        $module = 'Plaid';
        $menu = $event->menu;
        $menu->add([
            'title' => 'Plaid',
            'name' => 'plaid',
            'order' => 610,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => '',
            'navigation' => 'plaid-sidenav',
            'module' => $module,
            'permission' => 'plaid manage'
        ]);
    }
}
