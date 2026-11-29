<?php

namespace LaravelBackendToolkit\OdooSync\Support;

use Illuminate\Http\Client\Response;
use InvalidArgumentException;
use RuntimeException;

class OdooResponseParser
{
    /**
     * Parse a successful Odoo API response.
     */
    public function parse(Response $response, string $endpoint): array
    {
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
            return $this->decodeJwtPayload($data);
        }

        if (!is_array($data)) {
            throw new RuntimeException(
                'Unexpected Odoo response data type: ' . gettype($data)
            );
        }

        return $data;
    }

    /**
     * Decode JWT payload without verifying its signature.
     */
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
            throw new RuntimeException(
                'JWT payload decoding failed.'
            );
        }

        $data = json_decode($decoded, true);

        if (!is_array($data)) {
            throw new RuntimeException(
                'Invalid JWT payload JSON.'
            );
        }

        $data = $data['data'] ?? $data;

        if (!is_array($data)) {
            throw new RuntimeException(
                'Invalid JWT data structure.'
            );
        }

        return $data;
    }
}
