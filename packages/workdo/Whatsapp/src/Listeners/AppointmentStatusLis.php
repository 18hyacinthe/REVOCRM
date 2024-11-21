<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Appointment\Events\AppointmentStatus;
use Workdo\Whatsapp\Entities\SendMsg;


class AppointmentStatusLis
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
    public function handle(AppointmentStatus $event)
    {
        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is') == 'on' && !empty(company_setting('Whatsapp Appointment Status')) && company_setting('Whatsapp Appointment Status')  == true) {
            $request = $event->request;
            $schedule = $event->schedule;
            if (!empty($schedule->phone)) {
                $uArr = [
                    'appointment_name'=>$schedule->appointment->name,
                    'status'=>$schedule->status,
                ];
                SendMsg::SendMsgs($schedule->phone, $uArr,'Appointment Status', $schedule->created_by, $schedule->workspace);
            }
        }
    }
}
