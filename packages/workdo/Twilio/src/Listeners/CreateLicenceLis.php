<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\FixEquipment\Events\CreateLicence;
use Workdo\FixEquipment\Entities\FixAsset;
use App\Models\User;

class CreateLicenceLis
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
    public function handle(CreateLicence $event)
    {
        $license = $event->license;
        $asset = FixAsset::find($license->asset);

        $user = User::find($license->created_by);

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Licence')) && company_setting('Twilio New Licence')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'name' => $license->title,
                    'assets' => $asset->title
                ];
                SendMsg::SendMsgs($user->mobile_no ,  $uArr , 'New Licence');
            }

        }
    }
}
