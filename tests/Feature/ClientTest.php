<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use OiLab\OiLaravelUmami\Client;
use OiLab\OiLaravelUmami\Data\DataPointData;
use OiLab\OiLaravelUmami\Data\MetricData;
use OiLab\OiLaravelUmami\Data\UserData;
use OiLab\OiLaravelUmami\Data\WebsiteData;
use OiLab\OiLaravelUmami\Data\WebsiteStatsData;

function umami(array $overrides = []): Client
{
    return new Client(...array_merge([
        'baseUrl' => 'https://umami.test/api',
        'apiKey' => 'key',
        'defaultWebsiteId' => 'site-1',
    ], $overrides));
}

function statsPayload(): array
{
    return [
        'pageviews' => ['value' => 100, 'prev' => 80],
        'visitors' => ['value' => 50, 'prev' => 40],
        'visits' => ['value' => 60, 'prev' => 55],
        'bounces' => ['value' => 10, 'prev' => 12],
        'totaltime' => ['value' => 1234, 'prev' => 1000],
    ];
}

it('fetches website stats as a typed DTO and sends the api key header', function () {
    Http::fake(['umami.test/api/websites/site-1/stats*' => Http::response(statsPayload())]);

    $stats = umami()->stats();

    expect($stats)->toBeInstanceOf(WebsiteStatsData::class)
        ->and($stats->pageviews->value)->toBe(100)
        ->and($stats->visitors->prev)->toBe(40);

    Http::assertSent(fn ($request) => $request->hasHeader('x-umami-api-key', 'key'));
});

it('translates date options into epoch milliseconds', function () {
    Http::fake(['*/stats*' => Http::response(statsPayload())]);

    umami()->stats(options: [
        'startAt' => Carbon::parse('2024-01-01', 'UTC'),
        'endAt' => Carbon::parse('2024-01-08', 'UTC'),
    ]);

    Http::assertSent(fn ($request) => str_contains($request->url(), 'startAt=1704067200000')
        && str_contains($request->url(), 'endAt=1704672000000'));
});

it('normalizes the active visitors endpoint', function () {
    Http::fake(['*/active*' => Http::response([['x' => 7]])]);

    expect(umami()->activeVisitors()->visitors)->toBe(7);
});

it('maps the pageviews series into data points', function () {
    Http::fake(['*/pageviews*' => Http::response([
        'pageviews' => [['x' => '2024-01-01 00:00:00', 'y' => 5]],
        'sessions' => [['x' => '2024-01-01 00:00:00', 'y' => 3]],
    ])]);

    $pageviews = umami()->pageviews();

    expect($pageviews->pageviews[0])->toBeInstanceOf(DataPointData::class)
        ->and($pageviews->pageviews[0]->y)->toBe(5);
});

it('defaults metrics to the url dimension and returns a collection', function () {
    Http::fake(['*/metrics*' => Http::response([['x' => '/home', 'y' => 42], ['x' => null, 'y' => 3]])]);

    $metrics = umami()->metrics();

    expect($metrics)->toHaveCount(2)
        ->and($metrics->first())->toBeInstanceOf(MetricData::class)
        ->and($metrics->first()->x)->toBe('/home');

    Http::assertSent(fn ($request) => str_contains($request->url(), 'type=url'));
});

it('caches reporting responses and honors the fresh flag', function () {
    Http::fake(['*/stats*' => Http::response(statsPayload())]);

    $client = umami();
    $client->stats();
    $client->stats();

    Http::assertSentCount(1);

    $client->stats(fresh: true);

    Http::assertSentCount(2);
});

it('lists websites unwrapping the paginated data envelope', function () {
    Http::fake(['*/websites*' => Http::response([
        'data' => [['id' => 'w1', 'name' => 'Site', 'domain' => 'a.com']],
        'count' => 1,
    ])]);

    $websites = umami()->websites();

    expect($websites)->toHaveCount(1)
        ->and($websites->first())->toBeInstanceOf(WebsiteData::class)
        ->and($websites->first()->domain)->toBe('a.com');
});

it('creates a website via POST', function () {
    Http::fake(['*/websites' => Http::response(['id' => 'w2', 'name' => 'New site'])]);

    $website = umami()->createWebsite(['name' => 'New site', 'domain' => 'new.com']);

    expect($website->id)->toBe('w2');

    Http::assertSent(fn ($request) => $request->method() === 'POST' && $request['name'] === 'New site');
});

it('deletes a website and returns true', function () {
    Http::fake(['*/websites/w3' => Http::response([], 200)]);

    expect(umami()->deleteWebsite('w3'))->toBeTrue();
});

it('lists users as typed DTOs', function () {
    Http::fake(['*/users*' => Http::response(['data' => [['id' => 'u1', 'username' => 'admin', 'role' => 'admin']]])]);

    $users = umami()->users();

    expect($users->first())->toBeInstanceOf(UserData::class)
        ->and($users->first()->username)->toBe('admin');
});

it('logs in for self-hosted auth and caches the bearer token', function () {
    Http::fake([
        '*/auth/login' => Http::response(['token' => 'jwt-123']),
        '*/users*' => Http::response(['data' => []]),
    ]);

    $client = umami(['apiKey' => null, 'username' => 'admin', 'password' => 'secret']);
    $client->users();
    $client->users();

    Http::assertSent(fn ($request) => str_contains($request->url(), '/users')
        && $request->hasHeader('Authorization', 'Bearer jwt-123'));

    // 1 login (token cached) + 2 user requests.
    Http::assertSentCount(3);
});

it('throws when no website id is available', function () {
    Http::fake();

    expect(fn () => umami(['defaultWebsiteId' => null])->stats())
        ->toThrow(InvalidArgumentException::class);
});

it('throws when neither api key nor credentials are configured', function () {
    Http::fake();

    expect(fn () => umami(['apiKey' => null])->stats())
        ->toThrow(InvalidArgumentException::class, 'requires either an API key');
});
