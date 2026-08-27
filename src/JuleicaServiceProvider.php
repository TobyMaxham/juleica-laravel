<?php

declare(strict_types=1);

namespace JuleicaPhp\Laravel;

use Illuminate\Support\ServiceProvider;
use JuleicaPhp\Juleica\JuleicaClient;

final class JuleicaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(JuleicaClient::class, function ($app) {
            return new JuleicaClient(
                token: config('services.juleica.token'),
                baseUri: config('services.juleica.base_uri', 'https://app.juleica.de'),
            );
        });

        $this->app->alias(JuleicaClient::class, 'juleica');
    }
}
