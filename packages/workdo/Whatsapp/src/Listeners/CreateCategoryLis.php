<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\InnovationCenter\Events\CreateCategory;
use App\Models\User;

class CreateCategoryLis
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
    public function handle(CreateCategory $event)
    {
        $CreativityCategories = $event->CreativityCategories;
        $user = User::find($CreativityCategories->created_by);

        if (module_is_active('Whatsapp')  && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Category')) && company_setting('Whatsapp New Category')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'name'=> $CreativityCategories->title
                ];
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'New Category');
            }

        }
    }
}
