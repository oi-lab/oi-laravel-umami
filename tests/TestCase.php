<?php

namespace OiLab\OiLaravelUmami\Tests;

use OiLab\OiLaravelUmami\Facades\Umami;
use OiLab\OiLaravelUmami\OiLaravelUmamiServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Spatie\LaravelData\LaravelDataServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
            OiLaravelUmamiServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Umami' => Umami::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('oi-laravel-umami.base_url', 'https://umami.test/api');
        $app['config']->set('oi-laravel-umami.api_key', 'test-key');
        $app['config']->set('oi-laravel-umami.website_id', 'site-1');
        $app['config']->set('oi-laravel-umami.timezone', 'UTC');
        $app['config']->set('oi-laravel-umami.cache.ttl', 300);
        $app['config']->set('oi-laravel-umami.cache.token_ttl', 3600);
    }
}
