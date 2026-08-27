<?php

declare(strict_types=1);

namespace JuleicaPhp\Laravel\Tests;

use JuleicaPhp\Juleica\JuleicaClient;
use JuleicaPhp\Laravel\Facades\Juleica;

final class JuleicaFacadeTest extends TestCase
{
    public function test_the_facade_resolves_to_a_juleica_client_instance(): void
    {
        $this->assertInstanceOf(JuleicaClient::class, Juleica::getFacadeRoot());
    }

    public function test_the_juleica_alias_resolves_to_a_juleica_client_instance(): void
    {
        $this->assertInstanceOf(JuleicaClient::class, $this->app->make('juleica'));
    }
}
