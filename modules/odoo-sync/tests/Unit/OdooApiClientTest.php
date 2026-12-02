<?php

namespace LaravelBackendToolkit\OdooSync\Tests\Unit;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use LaravelBackendToolkit\OdooSync\Clients\OdooApiClient;
use LaravelBackendToolkit\OdooSync\Support\OdooResponseParser;
use LaravelBackendToolkit\OdooSync\Tests\TestCase;

class OdooApiClientTest extends TestCase
{
    private function makeClient(
        string $clientType = 'dashboard'
    ): OdooApiClient {
        return new OdooApiClient(
            baseUrl: 'https://odoo.example.com',
            apiKey: 'test-api-key',
            parser: new OdooResponseParser,
            timeout: 30,
            clientType: $clientType,
        );
    }

    public function test_it_sends_a_get_request_with_required_headers(): void
    {
        Http::fake([
            'odoo.example.com/*' => Http::response([
                'data' => [
                    ['id' => 1, 'name' => 'Brand A'],
                ],
            ], 200),
        ]);

        $client = $this->makeClient();

        $result = $client->get('api/v1/brand');

        $this->assertSame([
            ['id' => 1, 'name' => 'Brand A'],
        ], $result);

        Http::assertSent(function ($request) {
            return $request->hasHeader('x-api-key', 'test-api-key')
                && $request->hasHeader('x-client-type', 'dashboard')
                && $request->hasHeader('Accept', 'application/json');
        });
    }

    public function test_it_sends_the_configured_client_type(): void
    {
        Http::fake([
            'odoo.example.com/*' => Http::response([
                'data' => [],
            ], 200),
        ]);

        $client = $this->makeClient('website');

        $client->get('api/v1/brand');

        Http::assertSent(function ($request) {
            return $request->hasHeader('x-client-type', 'website');
        });
    }

    public function test_it_sends_query_parameters(): void
    {
        Http::fake([
            'odoo.example.com/*' => Http::response([
                'data' => [],
            ], 200),
        ]);

        $client = $this->makeClient();

        $client->get('api/v1/brand', [
            'page' => 2,
            'limit' => 10,
        ]);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://odoo.example.com/api/v1/brand?page=2&limit=10';
        });
    }

    public function test_it_rejects_an_invalid_base_url(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new OdooApiClient(
            baseUrl: 'invalid-url',
            apiKey: 'test-api-key',
            parser: new OdooResponseParser,
        );
    }

    public function test_it_rejects_an_empty_api_key(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new OdooApiClient(
            baseUrl: 'https://odoo.example.com',
            apiKey: ' ',
            parser: new OdooResponseParser,
        );
    }

    public function test_it_rejects_an_invalid_endpoint(): void
    {
        $client = $this->makeClient();

        $this->expectException(InvalidArgumentException::class);

        $client->get('https://malicious.example.com/api');
    }

    public function test_it_rejects_an_invalid_timeout(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new OdooApiClient(
            baseUrl: 'https://odoo.example.com',
            apiKey: 'test-api-key',
            parser: new OdooResponseParser,
            timeout: 0,
        );
    }

    public function test_it_handles_http_error_responses(): void
    {
        Http::fake([
            'odoo.example.com/*' => Http::response([
                'message' => 'Unauthorized',
            ], 401),
        ]);

        $client = $this->makeClient();

        $this->expectException(\RuntimeException::class);

        $client->get('api/v1/brand');
    }

    public function test_it_handles_connection_failures(): void
    {
        Http::fake([
            'odoo.example.com/*' => function () {
                throw new \Illuminate\Http\Client\ConnectionException(
                    'Connection failed.'
                );
            },
        ]);

        $client = $this->makeClient();

        $this->expectException(
            \Illuminate\Http\Client\ConnectionException::class
        );

        $client->get('api/v1/brand');
    }

    public function test_it_rejects_an_empty_client_type(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeClient(' ');
    }
}
