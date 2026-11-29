
<?php

namespace LaravelBackendToolkit\OdooSync\Clients;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;

class OdooApiClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $apiKey,
        private readonly int $timeout = 30,
    ) {
        if (empty($this->baseUrl) || !filter_var($this->baseUrl, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('Invalid Odoo base URL.');
        }

        if (empty($this->apiKey)) {
            throw new InvalidArgumentException('Odoo API key is required.');
        }
    }

   
public function get(
    string $endpoint,
    array $query = []
): array {
    if (
        trim($endpoint) === ''
        || str_starts_with($endpoint, '//')
        || filter_var($endpoint, FILTER_VALIDATE_URL)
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
        'x-client-type' => 'dashboard',
        'Accept' => 'application/json',
    ])
        ->timeout($this->timeout)
        ->get($url, $query);

    return $this->parseResponse($response, $endpoint);
}


    private function parseResponse(
        Response $response,
        string $endpoint
    ): array {
        if (!$response->successful()) {
            throw new RuntimeException(
                "Odoo API request failed for {$endpoint}. HTTP status: {$response->status()}"
            );
        }

        $data = $response->json('data');

        if ($data === null) {
            throw new RuntimeException(
                "Missing data field in Odoo response for {$endpoint}."
            );
        }

        if (is_string($data)) {
            $data = $this->decodeJwtPayload($data);
        }

        if (!is_array($data)) {
            throw new RuntimeException(
                'Unexpected Odoo response data type.'
            );
        }

        return $data;
    }

    private function decodeJwtPayload(string $token): array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            throw new InvalidArgumentException('Invalid JWT format.');
        }

        $payload = strtr($parts[1], '-_', '+/');
        $padding = (4 - strlen($payload) % 4) % 4;

        $decoded = base64_decode(
            $payload . str_repeat('=', $padding),
            true
        );

        if ($decoded === false) {
            throw new RuntimeException('JWT payload decoding failed.');
        }

        $data = json_decode($decoded, true);

        if (!is_array($data)) {
            throw new RuntimeException('Invalid JWT payload JSON.');
        }

        $data = $data['data'] ?? $data;

        if (!is_array($data)) {
            throw new RuntimeException('Invalid JWT data structure.');
        }

        return $data;
    }
}
