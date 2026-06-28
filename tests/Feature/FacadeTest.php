<?php

use Illuminate\Support\Facades\Http;
use OiLab\OiLaravelUmami\Client;
use OiLab\OiLaravelUmami\Facades\Umami;

it('resolves the client as a singleton from the container', function () {
    expect(app(Client::class))->toBeInstanceOf(Client::class)
        ->and(app(Client::class))->toBe(app(Client::class))
        ->and(app('umami'))->toBeInstanceOf(Client::class);
});

it('proxies calls through the Umami facade using configured values', function () {
    Http::fake(['umami.test/api/websites/site-1/stats*' => Http::response([
        'pageviews' => ['value' => 100, 'prev' => 80],
        'visitors' => ['value' => 50, 'prev' => 40],
        'visits' => ['value' => 60, 'prev' => 55],
        'bounces' => ['value' => 10, 'prev' => 12],
        'totaltime' => ['value' => 1234, 'prev' => 1000],
    ])]);

    expect(Umami::stats()->visitors->value)->toBe(50);

    Http::assertSent(fn ($request) => $request->hasHeader('x-umami-api-key', 'test-key'));
});
