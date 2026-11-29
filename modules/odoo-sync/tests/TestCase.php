
<?php

namespace LaravelBackendToolkit\OdooSync\Tests;

use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            \LaravelBackendToolkit\OdooSync\OdooSyncServiceProvider::class,
        ];
    }
}
