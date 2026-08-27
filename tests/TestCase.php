<?php

declare(strict_types=1);

namespace JuleicaPhp\Laravel\Tests;

use JuleicaPhp\Laravel\JuleicaServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            JuleicaServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('services.juleica.token', 'test-token');
    }
}
