<?php

namespace Modules\CinetPay\Listeners;
use App\Events\SuperAdminSettingMenuEvent;

class SuperAdminSettingMenuListener
{
    /**
     * Handle the event.
     */
    public function handle(SuperAdminSettingMenuEvent $event): void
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
