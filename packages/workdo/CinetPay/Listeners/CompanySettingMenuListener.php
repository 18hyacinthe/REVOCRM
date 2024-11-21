<?php

namespace Modules\CinetPay\Listeners;

use App\Events\CompanySettingMenuEvent;

class CompanySettingMenuListener
{
    /**
     * Handle the event.
     */
    public function handle(CompanySettingMenuEvent $event): void
    {
        $module = 'CinetPay';
        $menu = $event->menu;
        $menu->add([
            'title' => __('CinetPay'),
            'name' => 'cinetpay',
            'order' => 1310,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => '',
            'navigation' => 'cinetpay-sidenav',
            'module' => $module,
            'permission' => 'cinetpay manage'
        ]);
    }
}
