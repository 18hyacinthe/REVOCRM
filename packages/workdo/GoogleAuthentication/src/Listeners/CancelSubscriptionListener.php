<?php

namespace Workdo\GoogleAuthentication\Listeners;

use App\Events\CancelSubscription;
use App\Models\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class CancelSubscriptionListener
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
    public function handle($event)
    {
        $company_id = $event->company_id;
        $workspace_id = $event->workspace_id;
        $user_module = $event->user_module;
        if(!empty($user_module))
        {
            if ("GoogleAuthentication" ==  $user_module)
            {
                User::where('created_by',$company_id)->orWhereIn('id', [$company_id])->update(['google2fa_secret' => null,'google2fa_enable' => 0]);
            }
        }
    }
}
