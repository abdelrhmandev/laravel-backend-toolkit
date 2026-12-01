# Odoo Sync – Architecture

## 1. Overview

The Odoo Sync module provides a reusable integration layer for communicating with Odoo APIs from Laravel applications.

It separates HTTP communication, response parsing, and integration logic into dedicated components to keep the implementation organized, maintainable, and testable.

## 2. Module Structure

```text
modules/odoo-sync/
├── app/
│   ├── Clients/
│   │   └── OdooApiClient.php
│   ├── Services/
│   │   └── OdooSyncService.php
│   └── Support/
│       └── OdooResponseParser.php
├── config/
│   └── odoo-sync.php
├── tests/
└── OdooSyncServiceProvider.php
```

## 3. Core Components

### OdooSyncServiceProvider

The Laravel service provider is responsible for registering the module's services in the Laravel service container and publishing its configuration.

It enables Laravel applications to discover and use the module through standard dependency injection.

### OdooApiClient

The API client handles HTTP communication with Odoo.

Its responsibilities include:

- Building API requests.
- Applying the configured API base URL.
- Sending API key credentials.
- Applying request timeout settings.
- Handling HTTP responses.

### OdooSyncService

The service provides a higher-level interface for Odoo integration operations.

It coordinates API requests through the API client and keeps application-level integration logic separate from low-level HTTP communication.

### OdooResponseParser

The response parser is responsible for processing Odoo API responses into a consistent structure that can be consumed by the service layer.

## 4. Request Flow

The module follows this request flow:

```text
Laravel Application
        |
        v
OdooSyncService
        |
        v
OdooApiClient
        |
        v
Odoo API
        |
        v
HTTP Response
        |
        v
OdooResponseParser
        |
        v
Structured
