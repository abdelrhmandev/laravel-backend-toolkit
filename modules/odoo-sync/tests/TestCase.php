
<?php

namespace LaravelBackendToolkit\OdooSync\Tests;

use LaravelBackendToolkit\OdooSync\OdooSyncServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            OdooSyncServiceProvider::class,
        ];
    }
}
