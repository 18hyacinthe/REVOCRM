<?php

namespace Workdo\GoogleAuthentication\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class ViewComposer extends ServiceProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     */
    public function boot(){
        view()->composer(['users.profile'], function ($view) {
            if(\Auth::check())
            {
                if(module_is_active('GoogleAuthentication') && Auth::user()->isAbleTo('google authentication manage'))
                {

                    $user = Auth::user();
                    $google2fa_url = "";
                    $secret_key = "";
                    if($user->google2fa_enable == 0 && $user->google2fa_secret != null)
                    {
                        $google2fa = (new \PragmaRX\Google2FAQRCode\Google2FA());
                        $google2fa_url = $google2fa->getQRCodeInline(
                            config('app.name'),
                            $user->email,
                            $user->google2fa_secret
                        );
                        $secret_key = $user->google2fa_secret;
                    }

                    $data = array(
                        'user' => $user,
                        'secret' => $secret_key,
                        'google2fa_url' => $google2fa_url
                    );
                    $view->getFactory()->startPush('profile_setting_sidebar', view('google-authentication::setting.sidebar'));
                    $view->getFactory()->startPush('profile_setting_sidebar_div', view('google-authentication::setting.nav_containt_div',compact('data')));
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
