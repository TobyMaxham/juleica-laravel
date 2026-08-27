<?php

declare(strict_types=1);

namespace JuleicaPhp\Laravel\Tests;

use JuleicaPhp\Juleica\JuleicaClient;
use ReflectionClass;

final class JuleicaServiceProviderTest extends TestCase
{
    public function test_it_resolves_juleica_client_as_a_singleton(): void
    {
        $first = $this->app->make(JuleicaClient::class);
        $second = $this->app->make(JuleicaClient::class);

        $this->assertInstanceOf(JuleicaClient::class, $first);
        $this->assertSame($first, $second);
    }

    public function test_it_configures_the_juleica_client_from_config(): void
    {
        $this->app['config']->set('services.juleica.token', 'my-secret-token');
        $this->app['config']->set('services.juleica.base_uri', 'https://example.test');

        // Client is a singleton, resolve fresh to pick up the config changed above.
        $this->app->forgetInstance(JuleicaClient::class);

        $client = $this->app->make(JuleicaClient::class);

        $reflection = new ReflectionClass($client);

        $tokenProperty = $reflection->getProperty('token');
        $tokenProperty->setAccessible(true);

        $baseUriProperty = $reflection->getProperty('baseUri');
        $baseUriProperty->setAccessible(true);

        $this->assertSame('my-secret-token', $tokenProperty->getValue($client));
        $this->assertSame('https://example.test', $baseUriProperty->getValue($client));
    }

    public function test_it_uses_the_default_base_uri_when_not_configured(): void
    {
        $client = $this->app->make(JuleicaClient::class);

        $reflection = new ReflectionClass($client);
        $baseUriProperty = $reflection->getProperty('baseUri');
        $baseUriProperty->setAccessible(true);

        $this->assertSame('https://app.juleica.de', $baseUriProperty->getValue($client));
    }
}
