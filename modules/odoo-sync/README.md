# Odoo Sync

A reusable Laravel module for integrating Laravel applications with Odoo APIs.

The module provides a configurable API client, centralized HTTP communication, response parsing, and a service layer that helps keep Odoo integration logic organized and testable.

## Features

- Configurable Odoo API base URL and API key.
- Centralized HTTP communication through a dedicated API client.
- Configurable request timeout and client type.
- Response parsing through a dedicated parser.
- Laravel service container integration.
- Reusable service layer for fetching data from Odoo.
- Unit and feature tests.

## Requirements

- PHP 8.2 or higher.
- Laravel 12 or Laravel 13.

## Installation

Add the GitHub repository to your Laravel application's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/abdelrhmandev/laravel-backend-toolkit"
        }
    ]
}
```

Install the package:

```bash
composer require abdelrhmandev/laravel-backend-toolkit:dev-main
```

Publish the module configuration:

```bash
php artisan vendor:publish --tag=odoo-sync-config
```

## Configuration

Add the following environment variables to your Laravel application's `.env` file:

```env
ODOO_API_BASE_URL=https://your-odoo-api.example.com
ODOO_API_KEY=your-api-key
ODOO_API_TIMEOUT=30
ODOO_API_CLIENT_TYPE=dashboard
```

The configuration file is available at:

`config/odoo-sync.php`

## Usage

Resolve the service from Laravel's service container:

```php
use LaravelBackendToolkit\OdooSync\Services\OdooSyncService;

$odoo = app(OdooSyncService::class);

$brands = $odoo->fetch('api/v1/brand');

$paginatedBrands = $odoo->fetch('api/v1/brand', [
    'page' => 1,
    'limit' => 10,
]);
```

The service delegates API communication to the configured Odoo API client.

## Testing

The module includes unit and feature tests using PHPUnit and Orchestra Testbench.

Run the test suite from the package root:

```bash
vendor/bin/phpunit
```

## Architecture

The module separates responsibilities into dedicated components:

- **OdooApiClient:** Handles HTTP communication with the Odoo API.
- **OdooResponseParser:** Handles API response parsing.
- **OdooSyncService:** Provides a reusable service layer for fetching Odoo data.
- **OdooSyncServiceProvider:** Registers services and configuration with Laravel.

See [ARCHITECTURE.md](ARCHITECTURE.md) for more details.

## Project Status

This module is part of the Laravel Backend Toolkit and is intended as a reusable foundation for Laravel-to-Odoo API integrations.

The project is under active development.
