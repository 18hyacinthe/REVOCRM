<?php

namespace Workdo\GoogleAuthentication\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Workdo\GoogleAuthentication\Providers\EventServiceProvider;
use Workdo\GoogleAuthentication\Providers\RouteServiceProvider;

class GoogleAuthenticationServiceProvider extends ServiceProvider
{

    protected $moduleName = 'GoogleAuthentication';
    protected $moduleNameLower = 'googleauthentication';

    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(EventServiceProvider::class);

        $this->mergeConfigFrom(
            __DIR__.'/../config/google2fa.php', 'google2fa'
        );
    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'google-authentication');
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->registerTranslations();
        $this->autoPublishConfig();
        $this->registerMiddleware('2fa');
    }

    protected function autoPublishConfig()
    {
        $configPath = config_path('google2fa.php');

        // Check if the config file already exists
        if (!File::exists($configPath)) {
            // Copy the config file to the application's config directory
            File::copy(__DIR__.'/../config/google2fa.php', $configPath);
        }
    }

    protected function registerMiddleware($alias)
    {
        $router = $this->app['router'];

        $router->aliasMiddleware($alias, \PragmaRX\Google2FALaravel\Middleware::class);
    }

    /**
     * Register translations.
     *
     * @return void
     */
    public function registerTranslations()
    {
        $langPath = resource_path('lang/modules/' . $this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(__DIR__.'/../Resources/lang');
        }
    }
}
