<?php

namespace Workdo\CMMS\Listeners;

use App\Events\CompanyMenuEvent;

class CompanyMenuListener
{
    /**
     * Handle the event.
     */
    public function handle(CompanyMenuEvent $event): void
    {
        $module = 'CMMS';
        $menu = $event->menu;
        $menu->add([
            'category' => 'General',
            'title' => __('CMMS Dashboard'),
            'icon' => '',
            'name' => 'cmms-dashboard',
            'parent' => 'dashboard',
            'order' => 110,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => 'cmms.dashboard',
            'module' => $module,
            'permission' => 'cmms dashboard manage'
        ]);
        $menu->add([
            'category' => 'Operations',
            'title' => __('CMMS'),
            'icon' => 'circles',
            'name' => 'cmms',
            'parent' => null,
            'order' => 650,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => '',
            'module' => $module,
            'permission' => 'cmms manage'
        ]);
        $menu->add([
            'category' => 'Operations',
            'title' => __('Location'),
            'icon' => '',
            'name' => 'location',
            'parent' => 'cmms',
            'order' => 10,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => 'location.index',
            'module' => $module,
            'permission' => 'location manage'
        ]);
        $menu->add([
            'category' => 'Operations',
            'title' => __('Work Order'),
            'icon' => '',
            'name' => 'work-order',
            'parent' => 'cmms',
            'order' => 15,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => 'workorder.index',
            'module' => $module,
            'permission' => 'workorder manage'
        ]);
        $menu->add([
            'category' => 'Operations',
            'title' => __('Components'),
            'icon' => '',
            'name' => 'component',
            'parent' => 'cmms',
            'order' => 20,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => 'component.index',
            'module' => $module,
            'permission' => 'components manage'
        ]);
        $menu->add([
            'category' => 'Operations',
            'title' => __('Pms'),
            'icon' => '',
            'name' => 'pms',
            'parent' => 'cmms',
            'order' => 30,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => 'pms.index',
            'module' => $module,
            'permission' => 'pms manage'
        ]);
        $menu->add([
            'category' => 'Operations',
            'title' => __('Suppliers'),
            'icon' => '',
            'name' => 'suppliers',
            'parent' => 'cmms',
            'order' => 35,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => 'supplier.index',
            'module' => $module,
            'permission' => 'suppliers manage'
        ]);
        $menu->add([
            'category' => 'Operations',
            'title' => __('POs'),
            'icon' => '',
            'name' => 'cmms_pos',
            'parent' => 'cmms',
            'order' => 40,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => 'cmms_pos.index',
            'module' => $module,
            'permission' => 'POs purchase order manage'
        ]);
    }
}
