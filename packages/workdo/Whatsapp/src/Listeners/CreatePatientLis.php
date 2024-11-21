<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\HospitalManagement\Events\CreatePatient;
use Workdo\Whatsapp\Entities\SendMsg;

class CreatePatientLis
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
    public function handle(CreatePatient $event)
    {
        $patient = $event->patient;
        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Patient')) && company_setting('Whatsapp New Patient')  == true) {

            if(!empty($patient) && !empty($patient->contact_no))
            {
                $uArr = [
                    'patient_name' => $patient->name
                ];
                SendMsg::SendMsgs($patient->contact_no , $uArr , 'New Patient');
            }
        }
    }
}
