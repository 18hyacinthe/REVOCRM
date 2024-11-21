<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\SupportTicket\Events\CreatePublicTicket;
use App\Models\User;

class CreatePublicTicketLis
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
    public function handle(CreatePublicTicket $event)
    {
        $ticket = $event->ticket;
        $company_id = $ticket->created_by;
        $workspace_id = $ticket->workspace_id;
        $user = User::find($company_id);

        if (module_is_active('Twilio',$ticket->created_by,$ticket->workspace_id) && company_setting('twilio_notification_is',$ticket->created_by,$ticket->workspace_id)=='on' && !empty(company_setting('Twilio New Ticket',$ticket->created_by,$ticket->workspace_id)) && company_setting('Twilio New Ticket',$ticket->created_by,$ticket->workspace_id)  == true) {

           
            $uArr = [
                'ticket_name' => $ticket->name,
                'date' => company_date_formate($ticket->created_at)
            ];

            // SendSlackMsg
            if(!empty($user->mobile_no)){
            SendMsg::SendMsgs($user->mobile_no ,$uarr, $company_id ,$workspace_id);
            }

        }
    }
}
