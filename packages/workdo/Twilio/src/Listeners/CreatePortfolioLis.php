<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\Portfolio\Events\CreatePortfolio;
use Workdo\Portfolio\Entities\PortfolioCategory;
use App\Models\User;

class CreatePortfolioLis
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
    public function handle(CreatePortfolio $event)
    {
        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Portfolio')) && company_setting('Twilio New Portfolio')  == true)
        {
            $portfolio = $event->portfolio;
            $category =  PortfolioCategory::find($portfolio->category);
            $user = User::where('id',$portfolio->created_by)->first();

            if (!empty($user->mobile_no)) {
                $uArr = [
                    'portfolio_name' => $portfolio->title,
                    'portfolio_category' => $category->title,
                ];
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'New Portfolio');
            }
        }
    }
}
