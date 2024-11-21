<?php

namespace Workdo\AIImage\Listeners;

use App\Events\CompanyMenuEvent;

class CompanyMenuListener
{
    /**
     * Handle the event.
     */
    public function handle(CompanyMenuEvent $event): void
    {
        $module = 'AIImage';
        $menu = $event->menu;

        $menu->add([
            'category' => 'AI',
            'title' => __('AI'),
            'icon' => 'brand-gitlab',
            'name' => 'ai',
            'parent' => null,
            'order' => 715,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => '',
            'module' => $module,
            'permission' => 'sidebar ai manage'
        ]);
        $menu->add([
            'category' => 'AI',
            'title' => __('AI Image'),
            'icon' => '',
            'name' => 'ai-image',
            'parent' => 'ai',
            'order' => 15,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => 'ai.image.index',
            'module' => $module,
            'permission' => 'ai image manage'
        ]);
        $menu->add([
            'category' => 'AI',
            'title' => __('History'),
            'icon' => '',
            'name' => 'ai-history',
            'parent' => 'ai',
            'order' => 20,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => '',
            'module' => $module,
            'permission' => null
        ]);
        $menu->add([
            'category' => 'AI',
            'title' => __('AI Image'),
            'icon' => '',
            'name' => 'history-ai-image',
            'parent' => 'ai-history',
            'order' => 15,
            'ignore_if' => [],
            'depend_on' => [],
            'route' => 'ai.image.history',
            'module' => $module,
            'permission' => 'image history manage'
        ]);
    }
}
