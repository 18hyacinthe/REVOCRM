<?php

namespace Workdo\CinetPay\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use App\Facades\ModuleFacade as Module;

class ViewComposer extends ServiceProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     */
    public function boot(){
        view()->composer(['plans.marketplace','plans.planpayment'], function ($view)
        {
            if(Auth::check())
            {
                $admin_settings = getAdminAllSetting();
                if(Module::isEnabled('CinetPay') && (isset($admin_settings['cinetpay_is_on']) ? $admin_settings['cinetpay_is_on'] : 'off') == 'on' && !empty($admin_settings['cinetpay_api_key']) && !empty($admin_settings['cinetpay_site_id']))
                {
                    $view->getFactory()->startPush('company_plan_payment', view('cinet-pay::payment.plan_payment'));
                }
            }

        });
    }
    public function register()
    {
        //
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
