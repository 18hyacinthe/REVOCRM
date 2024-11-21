<?php

namespace Workdo\Twilio\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Workdo\Twilio\Entities\SendMsg;
use Workdo\PropertyManagement\Events\CreateTenant;
use Workdo\PropertyManagement\Entities\Property;
use App\Models\User;

class CreateTenantLis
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
    public function handle(CreateTenant $event)
    {
        $tenant = $event->tenant;
        $property = Property::find($tenant->property_id);
        $user = User::find($tenant->user_id);

        if (module_is_active('Twilio') && company_setting('twilio_notification_is')=='on' && !empty(company_setting('Twilio New Tenant')) && company_setting('Twilio New Tenant')  == true) {

            if(!empty($user->mobile_no))
            {
                $uArr = [
                    'user_name' => $user->name,
                    'property_name' => $property->name
                ];
                SendMsg::SendMsgs($user->mobile_no, $uArr , 'New Tenant');
            }
        }
    }
}
