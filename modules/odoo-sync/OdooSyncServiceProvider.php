
<?php

namespace LaravelBackendToolkit\OdooSync;

use Illuminate\Support\ServiceProvider;
use LaravelBackendToolkit\OdooSync\Clients\OdooApiClient;
use LaravelBackendToolkit\OdooSync\Services\OdooSyncService;
use LaravelBackendToolkit\OdooSync\Support\OdooResponseParser;

class OdooSyncServiceProvider extends ServiceProvider
{
    /**
     * Register package services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/config/odoo-sync.php',
            'odoo-sync'
        );

        $this->app->singleton(OdooResponseParser::class);

        $this->app->singleton(
            OdooApiClient::class,
            function ($app) {
                return new OdooApiClient(
                    baseUrl: (string) config('odoo-sync.base_url'),
                    apiKey: (string) config('odoo-sync.api_key'),
                    parser: $app->make(OdooResponseParser::class),
                    timeout: (int) config('odoo-sync.timeout', 30),
                    clientType: (string) config(
                        'odoo-sync.client_type',
                        'dashboard'
                    ),
                );
            }
        );

        $this->app->singleton(OdooSyncService::class);
    }

    /**
     * Bootstrap package services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/config/odoo-sync.php' => config_path('odoo-sync.php'),
        ], 'odoo-sync-config');
    }
}
