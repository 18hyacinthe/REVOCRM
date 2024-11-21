<?php

namespace Workdo\GoogleCaptcha\Providers;

use Illuminate\Support\ServiceProvider;

class ViewComposer extends ServiceProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     *
     */
    public function boot(){
        view()->composer(['auth.login','auth.register','auth.forgot-password','marketplace.pricing','landingpage::layouts.pricing'], function ($view)
        {
            $admin_settings = getAdminAllSetting();
            if(isset($admin_settings['google_recaptcha_is_on']) && $admin_settings['google_recaptcha_is_on'] == 'on' && !empty($admin_settings['google_recaptcha_version']) && !empty($admin_settings['google_recaptcha_key']) && !empty($admin_settings['google_recaptcha_secret']))
                {
                $view->getFactory()->startPush('recaptcha_field', view('google-captcha::recaptcha.recaptcha',compact('admin_settings')));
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
