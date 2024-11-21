<?php

namespace Workdo\Whatsapp\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Whatsapp\Entities\SendMsg;
use Workdo\Assets\Events\CreateAssetDistribution;
use App\Models\User;

class CreateAssetDistributionLis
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
    public function handle(CreateAssetDistribution $event)
    {
        $asset = $event->asset;
        $user = User::find($asset->created_by);

        if (module_is_active('Whatsapp')  && company_setting('whatsapp_notification_is')=='on' && !empty(company_setting('Whatsapp New Asset Distribution')) && company_setting('Whatsapp New Asset Distribution')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'asset' => $asset->name
                ];
                
                SendMsg::SendMsgs($user->mobile_no , $uArr , 'New Asset Distribution');
            }

        }
    }
}
