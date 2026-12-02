<?php

namespace LaravelBackendToolkit\OdooSync\Tests\Unit;

use Illuminate\Support\Facades\Http;
use LaravelBackendToolkit\OdooSync\Support\OdooResponseParser;
use LaravelBackendToolkit\OdooSync\Tests\TestCase;
use RuntimeException;

class OdooResponseParserTest extends TestCase
{
    private OdooResponseParser $parser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->parser = new OdooResponseParser;
    }

    public function test_it_parses_array_data_from_successful_response(): void
    {
        Http::fake([
            '*' => Http::response([
                'data' => [
                    ['id' => 1, 'name' => 'Brand A'],
                ],
            ], 200),
        ]);

        $response = Http::get('https://odoo.example.com/api/v1/brand');

        $result = $this->parser->parse(
            $response,
            'api/v1/brand'
        );

        $this->assertSame([
            ['id' => 1, 'name' => 'Brand A'],
        ], $result);
    }

    public function test_it_decodes_jwt_payload(): void
    {
        $payload = base64_encode(json_encode([
            'data' => [
                ['id' => 1, 'name' => 'Brand A'],
            ],
        ]));

        $payload = rtrim(strtr($payload, '+/', '-_'), '=');

        $token = 'header.' . $payload . '.signature';

        Http::fake([
            '*' => Http::response([
                'data' => $token,
            ], 200),
        ]);

        $response = Http::get('https://odoo.example.com/api/v1/brand');

        $result = $this->parser->parse(
            $response,
            'api/v1/brand'
        );

        $this->assertSame([
            ['id' => 1, 'name' => 'Brand A'],
        ], $result);
    }

    public function test_it_rejects_unsuccessful_responses(): void
    {
        Http::fake([
            '*' => Http::response([], 500),
        ]);

        $response = Http::get('https://odoo.example.com/api/v1/brand');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('HTTP status: 500');

        $this->parser->parse($response, 'api/v1/brand');
    }

    public function test_it_rejects_missing_data_field(): void
    {
        Http::fake([
            '*' => Http::response([
                'message' => 'Success',
            ], 200),
        ]);

        $response = Http::get('https://odoo.example.com/api/v1/brand');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Missing data field');

        $this->parser->parse($response, 'api/v1/brand');
    }

    public function test_it_rejects_invalid_jwt_format(): void
    {
        Http::fake([
            '*' => Http::response([
                'data' => 'invalid-token',
            ], 200),
        ]);

        $response = Http::get('https://odoo.example.com/api/v1/brand');

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid JWT format');

        $this->parser->parse($response, 'api/v1/brand');
    }

    public function test_it_rejects_invalid_jwt_payload_json(): void
    {
        $payload = base64_encode('not-valid-json');
        $payload = rtrim(strtr($payload, '+/', '-_'), '=');

        Http::fake([
            '*' => Http::response([
                'data' => 'header.' . $payload . '.signature',
            ], 200),
        ]);

        $response = Http::get('https://odoo.example.com/api/v1/brand');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Invalid JWT payload JSON');

        $this->parser->parse($response, 'api/v1/brand');
    }


    public function test_it_rejects_unexpected_data_type(): void
    {
        Http::fake([
            '*' => Http::response([
                'data' => 123,
            ], 200),
        ]);

        $response = Http::get('https://odoo.example.com/api/v1/brand');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unexpected Odoo response data type: integer');

        $this->parser->parse($response, 'api/v1/brand');
    }

    public function test_it_rejects_invalid_jwt_base64_payload(): void
    {
        Http::fake([
            '*' => Http::response([
                'data' => 'header.@@@@.signature',
            ], 200),
        ]);

        $response = Http::get('https://odoo.example.com/api/v1/brand');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('JWT payload decoding failed');

        $this->parser->parse($response, 'api/v1/brand');
    }

    public function test_it_accepts_jwt_payload_without_nested_data_key(): void
    {
        $payload = base64_encode(json_encode([
            'id' => 1,
            'name' => 'Brand A',
        ]));

        $payload = rtrim(strtr($payload, '+/', '-_'), '=');

        Http::fake([
            '*' => Http::response([
                'data' => 'header.' . $payload . '.signature',
            ], 200),
        ]);

        $response = Http::get('https://odoo.example.com/api/v1/brand');

        $result = $this->parser->parse($response, 'api/v1/brand');

        $this->assertSame([
            'id' => 1,
            'name' => 'Brand A',
        ], $result);
    }
}
