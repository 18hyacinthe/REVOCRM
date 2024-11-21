<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\ToDo\Events\CreateToDo;
use App\Models\User;

class CreateToDoLis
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
    public function handle(CreateToDo $event)
    {
        $toDo = $event->toDo;
        $users = User::whereIn('id' , explode(',' , $toDo->assigned_to))->get();

        if (module_is_active('Whatsapp')  && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New To Do')) && company_setting('Whatsapp New To Do')  == true) {
            
            foreach($users as $user)
            {
                if(!empty($user->mobile_no))
                {
                    $uArr = [
                        'name' => $toDo->title,
                        'module' => $toDo->sub_module
                    ];
                    SendMsg::SendMsgs($user->mobile_no , $uArr , 'New To Do');
                }

            }
        }
    }
}
