
<?php

namespace LaravelBackendToolkit\OdooSync\Clients;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use LaravelBackendToolkit\OdooSync\Support\OdooResponseParser;

class OdooApiClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $apiKey,
        private readonly OdooResponseParser $parser,
        private readonly int $timeout = 30,
        private readonly string $clientType = 'dashboard',
    ) {
        $scheme = parse_url($this->baseUrl, PHP_URL_SCHEME);

        if (
            ! filter_var($this->baseUrl, FILTER_VALIDATE_URL)
            || ! in_array($scheme, ['http', 'https'], true)
        ) {
            throw new InvalidArgumentException(
                'Invalid Odoo base URL.'
            );
        }

        if (trim($this->apiKey) === '') {
            throw new InvalidArgumentException(
                'Odoo API key is required.'
            );
        }

        if ($this->timeout < 1) {
            throw new InvalidArgumentException(
                'Odoo API timeout must be greater than zero.'
            );
        }

        if (trim($this->clientType) === '') {
            throw new InvalidArgumentException(
                'Odoo client type is required.'
            );
        }
    }

    /**
     * Send a GET request to the Odoo API.
     */
    public function get(
        string $endpoint,
        array $query = []
    ): array {
        $endpoint = trim($endpoint);

        if (
            $endpoint === ''
            || str_starts_with($endpoint, '//')
            || filter_var($endpoint, FILTER_VALIDATE_URL)
            || str_contains($endpoint, '..')
            || str_contains($endpoint, '?')
            || str_contains($endpoint, '#')
        ) {
            throw new InvalidArgumentException(
                'Invalid Odoo API endpoint.'
            );
        }

        $url = rtrim($this->baseUrl, '/')
            . '/'
            . ltrim($endpoint, '/');

        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'x-client-type' => $this->clientType,
            'Accept' => 'application/json',
        ])
            ->timeout($this->timeout)
            ->get($url, $query);

        return $this->parser->parse(
            $response,
            $endpoint
        );
    }
}
