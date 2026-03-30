<?php

namespace Balouch\Toaster;

use Balouch\Toaster\Services\Toaster;
use Illuminate\Support\ServiceProvider;

class ToasterServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        // Merge package configuration
        $this->mergeConfigFrom(
            __DIR__.'/../config/toaster.php',
            'toaster'
        );

        // Register Toaster service as singleton
        $this->app->singleton('toaster', function ($app) {
            return new Toaster($app['session']);
        });

        // Register Toaster alias
        $this->app->alias('toaster', Toaster::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Load views
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'toaster');

        // Publish configuration file
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/toaster.php' => config_path('toaster.php'),
            ], 'toaster-config');

            // Publish views
            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/toaster'),
            ], 'toaster-views');
        }

        // Load helper file
        $this->loadHelpers();
    }

    /**
     * Load helper functions
     *
     * @return void
     */
    protected function loadHelpers()
    {
        $helpersPath = __DIR__.'/Helpers/helpers.php';
        
        if (file_exists($helpersPath)) {
            require_once $helpersPath;
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return ['toaster', Toaster::class];
    }
}
