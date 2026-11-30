
<?php

namespace LaravelBackendToolkit\OdooSync\Tests\Unit;

use InvalidArgumentException;
use LaravelBackendToolkit\OdooSync\Clients\OdooApiClient;
use LaravelBackendToolkit\OdooSync\Services\OdooSyncService;
use PHPUnit\Framework\TestCase;

class OdooSyncServiceTest extends TestCase
{
    public function test_it_fetches_data_from_odoo(): void
    {
        $expected = [
            ['id' => 1, 'name' => 'Brand A'],
        ];

        $client = $this->createMock(OdooApiClient::class);

        $client->expects($this->once())
            ->method('get')
            ->with('api/v1/brand', [])
            ->willReturn($expected);

        $service = new OdooSyncService($client);

        $result = $service->fetch('api/v1/brand');

        $this->assertSame($expected, $result);
    }

    public function test_it_passes_query_parameters_to_odoo_client(): void
    {
        $query = [
            'page' => 2,
            'limit' => 10,
        ];

        $expected = [
            ['id' => 1, 'name' => 'Brand A'],
        ];

        $client = $this->createMock(OdooApiClient::class);

        $client->expects($this->once())
            ->method('get')
            ->with('api/v1/brand', $query)
            ->willReturn($expected);

        $service = new OdooSyncService($client);

        $result = $service->fetch('api/v1/brand', $query);

        $this->assertSame($expected, $result);
    }

    public function test_it_trims_endpoint_before_fetching_data(): void
    {
        $expected = [];

        $client = $this->createMock(OdooApiClient::class);

        $client->expects($this->once())
            ->method('get')
            ->with('api/v1/brand', [])
            ->willReturn($expected);

        $service = new OdooSyncService($client);

        $result = $service->fetch('  api/v1/brand  ');

        $this->assertSame($expected, $result);
    }

    public function test_it_rejects_an_empty_endpoint(): void
    {
        $client = $this->createMock(OdooApiClient::class);

        $client->expects($this->never())
            ->method('get');

        $service = new OdooSyncService($client);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Odoo API endpoint is required.');

        $service->fetch('   ');
    }
}
