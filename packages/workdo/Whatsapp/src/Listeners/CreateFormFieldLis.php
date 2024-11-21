<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\FormBuilder\Events\CreateFormField;

class CreateFormFieldLis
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
    public function handle(CreateFormField $event)
    {
        $formbuilder = $event->formbuilder;
        $to = \Auth::user()->mobile_no;

        if (module_is_active('Whatsapp')  && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New FormField')) && company_setting('Whatsapp New FormField')  == true) {

            if(!empty($to))
            {
                $uArr = [
                    'name' => $formbuilder->name
                ]; 
                SendMsg::SendMsgs($to , $uArr , 'New FormField');
            }
           
        }
    }
}
