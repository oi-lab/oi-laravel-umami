<?php

namespace OiLab\OiLaravelUmami;

use Illuminate\Support\ServiceProvider;
use OiLab\OiLaravelUmami\Console\Commands\InstallAiSkillCommand;

class OiLaravelUmamiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/oi-laravel-umami.php',
            'oi-laravel-umami'
        );

        $this->app->singleton(Client::class, function ($app): Client {
            return new Client(
                baseUrl: config('oi-laravel-umami.base_url'),
                apiKey: config('oi-laravel-umami.api_key'),
                username: config('oi-laravel-umami.username'),
                password: config('oi-laravel-umami.password'),
                defaultWebsiteId: config('oi-laravel-umami.website_id'),
                timezone: config('oi-laravel-umami.timezone') ?? 'UTC',
                cachePrefix: config('oi-laravel-umami.cache.prefix', 'umami'),
                cacheTtl: (int) config('oi-laravel-umami.cache.ttl', 300),
                tokenCacheTtl: (int) config('oi-laravel-umami.cache.token_ttl', 3600),
            );
        });

        $this->app->alias(Client::class, 'umami');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallAiSkillCommand::class,
            ]);

            $this->publishes([
                __DIR__.'/../config/oi-laravel-umami.php' => config_path('oi-laravel-umami.php'),
            ], 'oi-laravel-umami-config');

            $this->publishes([
                __DIR__.'/../resources/stubs/ai-skill.md' => base_path('.claude/skills/oilab-laravel-umami/SKILL.md'),
            ], 'oi-laravel-umami-skill');
        }
    }
}
