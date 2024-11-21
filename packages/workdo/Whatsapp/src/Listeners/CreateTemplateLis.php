<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Feedback\Events\CreateTemplate;
use Workdo\Feedback\Entities\TemplateModule;

class CreateTemplateLis
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(CreateTemplate $event)
    {
        $templates = $event->templates;
        
        $module = TemplateModule::find($templates->module);
            $to = \Auth::user()->mobile_no;
        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Template')) && company_setting('Whatsapp New Template')  == true) {
            if(!empty($module) && !empty($to))
            {
                $uArr = [
                    'submodule_name' => $module->submodule,
                    'module_name' => $module->module,
                ];
            }

            SendMsg::SendMsgs($to , $uArr , 'New Template');

        }
    }
}
