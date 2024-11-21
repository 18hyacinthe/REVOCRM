<?php

namespace Workdo\Whatsapp\Listeners;

use App\Models\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Retainer\Events\CreateRetainer;

class CreateRetainerLis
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
    public function handle(CreateRetainer $event)
    {
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp Retainer create')) && company_setting('Whatsapp Retainer create')  == true)
        {
            $retainer = $event->retainer;
            $Assign_user_phone = User::where('id',$retainer->user_id)->first();
            if(!empty($Assign_user_phone->mobile_no))
            {
                $uArr = [
                    'retainer_id' => \Workdo\Retainer\Entities\Retainer::retainerNumberFormat($retainer->retainer_id),                
                ];
                SendMsg::SendMsgs($Assign_user_phone->mobile_no, $uArr , 'Retainer Create');
            }
        }
    }
}
