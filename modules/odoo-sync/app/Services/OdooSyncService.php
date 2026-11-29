
<?php

namespace LaravelBackendToolkit\OdooSync\Services;

use InvalidArgumentException;
use LaravelBackendToolkit\OdooSync\Clients\OdooApiClient;

class OdooSyncService
{
    public function __construct(
        private readonly OdooApiClient $client,
    ) {
    }

    /**
     * Fetch data from an Odoo API endpoint.
     */
    public function fetch(
        string $endpoint,
        array $query = []
    ): array {
        $endpoint = trim($endpoint);

        if ($endpoint === '') {
            throw new InvalidArgumentException(
                'Odoo API endpoint is required.'
            );
        }

        return $this->client->get($endpoint, $query);
    }
}

