<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Taskly\Events\CreateTaskComment;
use Illuminate\Support\Facades\Auth;

class CreateTaskCommentLis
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
    public function handle(CreateTaskComment $event)
    {
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is') == 'on' && !empty(company_setting('Whatsapp New Task Comment')) && company_setting('Whatsapp New Task Comment')  == true)
        {
            $comment = $event->comment;
            $to = Auth::user()->mobile_no;
            if(!empty($comment) && !empty($to))
            {
                $task = \Workdo\Taskly\Entities\Task::where('id',$comment->task_id)->first();
                $uArr = [
                    'task_name' => $task->title,
                ];

                SendMsg::SendMsgs($to,$uArr , 'New Task Comment');
            }
        }
    }
}
