<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\LMS\Events\CreateBlog;
use Illuminate\Support\Facades\Auth;
class CreateBlogLis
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
    public function handle(CreateBlog $event)
    {
        if(module_is_active('Whatsapp') && company_setting('whatsapp_notification_is') == 'on' && !empty(company_setting('Whatsapp New Blog')) && company_setting('Whatsapp New Blog')  == true)
        {
            $blog = $event->blog;
            $to = Auth::user()->mobile_no;
            if(!empty($blog) && !empty($to))
            {
                $store = \Workdo\LMS\Entities\Store::where('workspace_id',getActiveWorkSpace())->first();

                $uArr = [
                    'blog_name' => $blog->title,
                    'store_name' => $store->name
                ];
                SendMsg::SendMsgs($to ,$uArr , 'New Blog');
            }
        }
    }
}
