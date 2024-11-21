<?php

namespace Workdo\Whatsapp\Listeners;

use Workdo\SupportTicket\Entities\Ticket;
use Workdo\SupportTicket\Events\ReplyPublicTicket;
use Workdo\Whatsapp\Entities\SendMsg;
use App\Models\User;

class ReplyPublicTicketLis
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
    public function handle(ReplyPublicTicket $event)
    {
        $ticket = $event->conversion;
        $conversion = $ticket->sender;
        $ticket = Ticket::where('id', '=', $ticket->ticket_id)->first();
        $company_id = $ticket->created_by;
        $user = User::find($company_id);
        $workspace_id = $ticket->workspace_id;


        if (module_is_active('Whatsapp', $ticket->created_by, $ticket->workspace_id) && company_setting('whatsapp_notification_is', $ticket->created_by, $ticket->workspace_id) == 'on' && !empty(company_setting('Whatsapp New Ticket Reply', $ticket->created_by, $ticket->workspace_id)) && company_setting('Whatsapp New Ticket Reply', $ticket->created_by, $ticket->workspace_id) == true) {

            if (!empty($user->mobile_no)) {
                $uArr = [
                    'user_name' => $conversion,
                ];
                SendMsg::SendMsgs($user->mobile_no, $uArr, 'New Ticket Reply', $company_id, $workspace_id);
            }
        }
    }
}
