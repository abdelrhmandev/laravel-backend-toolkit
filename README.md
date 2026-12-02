# Laravel Backend Toolkit

A collection of reusable backend components and practical implementation patterns for Laravel applications.

The toolkit currently includes an **Odoo Sync** module for integrating Laravel applications with Odoo APIs. It focuses on clean architecture, configurable HTTP communication, reusable services, and automated testing.

## Goals

- Provide reusable backend integration components.
- Demonstrate practical Laravel architecture and design patterns.
- Simplify API communication and data synchronization.
- Promote maintainable, testable, and extensible backend code.

## Requirements

- PHP 8.2 or higher.
- Laravel 12 or Laravel 13.

## Current Modules

### Odoo Sync

A reusable Laravel module for communicating with Odoo APIs.

Features:

- Configurable Odoo API client.
- Centralized HTTP communication.
- Configurable request timeout and client type.
- API response parsing, including JWT payload decoding.
- Laravel service container integration.
- Configuration publishing.
- Unit and feature tests.

## Installation

Add the package repository to your application's `composer.json`:

```json
"repositories": [
    {
        "type": "vcs",
        "url": "https://github.com/abdelrhmandev/laravel-backend-toolkit"
    }
]
```

Then install the package:

```bash
composer require abdelrhmandev/laravel-backend-toolkit:dev-main
```

Laravel package auto-discovery registers the service provider automatically.

## Configuration

Publish the package configuration:

```bash
php artisan vendor:publish --tag=odoo-sync-config
```

Add the following variables to your `.env` file:

```env
ODOO_API_BASE_URL=https://your-odoo-api-url.com
ODOO_API_KEY=your-api-key
ODOO_API_TIMEOUT=30
ODOO_API_CLIENT_TYPE=dashboard
```

## Usage

Resolve the service through Laravel's service container:

```php
use LaravelBackendToolkit\OdooSync\Services\OdooSyncService;

$odoo = app(OdooSyncService::class);

$data = $odoo->fetch('api/v1/brand');
```

You can also pass query parameters:

```php
$data = $odoo->fetch('api/v1/brand', [
    'page' => 1,
]);
```

## Testing

The toolkit includes automated unit and feature tests using PHPUnit and Orchestra Testbench.

Run the test suite:

```bash
vendor/bin/phpunit
```

## License

This project is licensed under the MIT License.
