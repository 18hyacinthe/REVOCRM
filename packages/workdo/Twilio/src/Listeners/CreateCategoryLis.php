<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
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

        if (module_is_active('Twilio')  && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Category')) && company_setting('Twilio New Category')  == true) {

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
