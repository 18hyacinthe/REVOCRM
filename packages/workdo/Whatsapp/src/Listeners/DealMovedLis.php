<?php

namespace Workdo\Whatsapp\Listeners;

use App\Models\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Lead\Events\DealMoved;

class DealMovedLis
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
    public function handle(DealMoved $event)
    {
        if (module_is_active('Whatsapp') && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp Deal Moved')) && company_setting('Whatsapp Deal Moved')  == true)
        {
            $deal = $event->deal;
            $request = $event->request;
            $newStage = \Workdo\Lead\Entities\DealStage::where('id',$request->stage_id)->first();
            $user = \Workdo\Lead\Entities\UserDeal::where('deal_id',$deal->id)->get()->pluck('user_id')->toArray();
            $Assign_user_phone = User::whereIn('id', $user)->get();
            foreach($Assign_user_phone as $user)
            if (!empty($user->mobile_no))
            {
                $uArr = [
                    'deal_name' => $deal->name,
                    'old_stage' => $deal->stage->name,
                    'new_stage' => $newStage->name,
                ];
                SendMsg::SendMsgs($user->mobile_no, $uArr , 'Deal moved');
            }
        }
    }
}
