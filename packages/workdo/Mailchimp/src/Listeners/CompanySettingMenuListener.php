<?php

namespace Workdo\Mailchimp\Listeners;

use App\Events\CompanySettingMenuEvent;

class CompanySettingMenuListener
{
    /**
     * Handle the event.
     */
    public function handle(CompanySettingMenuEvent $event): void
    {
        $module = 'Mailchimp';
        $menu = $event->menu;
        $menu->add([
            'title' => __('MailChimp'),
            'name' => 'mailchimp',
            'order' => 720,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => '',
            'navigation' => 'mailchimp_sidenav',
            'module' => $module,
            'permission' => 'mailchimp manage'
        ]);
    }
}
