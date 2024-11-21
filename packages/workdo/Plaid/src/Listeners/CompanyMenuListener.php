<?php

namespace Workdo\Plaid\Listeners;

use App\Events\CompanyMenuEvent;

class CompanyMenuListener
{
    /**
     * Handle the event.
     */
    public function handle(CompanyMenuEvent $event): void
    {
        $module = 'Plaid';
        $menu = $event->menu;
        $menu->add([
            'category' => 'Finance',
            'title' => __('Bank Sync'),
            'icon' => 'home',
            'name' => 'plaid',
            'parent' => 'banking',
            'order' => 25,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => 'plaid.bank.transactions',
            'module' => $module,
            'permission' => 'plaid manage'
        ]);
    }
}
