<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Documents\Events\CreateDocuments;
use App\Models\User;

class CreateDocumentsLis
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
    public function handle(CreateDocuments $event)
    {

        $documents = $event->documents;
        $user = User::find($documents->user_id);

        if (module_is_active('Twilio')  && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Document')) && company_setting('Twilio New Document')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'name' => $documents->subject,
                    'user_name' => !empty($user) ? $user->name : '-'
                ];
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'New Document');
            }
        }
    }
}
