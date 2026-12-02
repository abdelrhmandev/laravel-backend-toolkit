<?php

namespace LaravelBackendToolkit\OdooSync\Tests\Feature;

use Illuminate\Support\Facades\Http;
use LaravelBackendToolkit\OdooSync\Clients\OdooApiClient;
use LaravelBackendToolkit\OdooSync\Services\OdooSyncService;
use LaravelBackendToolkit\OdooSync\Support\OdooResponseParser;
use LaravelBackendToolkit\OdooSync\Tests\TestCase;

class OdooSyncServiceProviderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'odoo-sync.base_url' => 'https://odoo.example.com',
            'odoo-sync.api_key' => 'test-api-key',
            'odoo-sync.timeout' => 30,
            'odoo-sync.client_type' => 'dashboard',
        ]);
    }

    public function test_it_registers_odoo_response_parser_as_singleton(): void
    {
        $first = $this->app->make(OdooResponseParser::class);
        $second = $this->app->make(OdooResponseParser::class);

        $this->assertInstanceOf(OdooResponseParser::class, $first);
        $this->assertSame($first, $second);
    }

    public function test_it_registers_odoo_api_client_as_singleton(): void
    {
        $first = $this->app->make(OdooApiClient::class);
        $second = $this->app->make(OdooApiClient::class);

        $this->assertInstanceOf(OdooApiClient::class, $first);
        $this->assertSame($first, $second);
    }

    public function test_it_uses_package_configuration_for_api_requests(): void
    {
        Http::fake([
            'odoo.example.com/*' => Http::response([
                'data' => [],
            ], 200),
        ]);

        $client = $this->app->make(OdooApiClient::class);

        $client->get('api/v1/brand');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://odoo.example.com/api/v1/brand'
                && $request->hasHeader('x-api-key', 'test-api-key')
                && $request->hasHeader('x-client-type', 'dashboard')
                && $request->hasHeader('Accept', 'application/json');
        });
    }

    public function test_it_registers_odoo_sync_service_as_singleton(): void
    {
        $first = $this->app->make(OdooSyncService::class);
        $second = $this->app->make(OdooSyncService::class);

        $this->assertInstanceOf(OdooSyncService::class, $first);
        $this->assertSame($first, $second);
    }

    public function test_it_publishes_package_configuration(): void
    {
        $this->artisan('vendor:publish', [
            '--tag' => 'odoo-sync-config',
            '--force' => true,
        ])->assertExitCode(0);

        $this->assertFileExists(
            config_path('odoo-sync.php')
        );
    }
}
