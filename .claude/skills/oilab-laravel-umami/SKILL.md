# OI Laravel Umami — AI Context

`oi-lab/oi-laravel-umami` is a typed Laravel wrapper around the
[Umami](https://umami.is) analytics REST API. It returns `spatie/laravel-data` DTOs
(under `OiLab\OiLaravelUmami\Data`) so responses are type-safe and discoverable by
`oi-laravel-ts`.

## When to use

Use this package whenever the app needs to read Umami analytics (stats, active visitors,
pageview/session series, metrics) or manage Umami websites and users from Laravel.

## Configuration

Config key: `oi-laravel-umami` (`config/oi-laravel-umami.php`). Publish with:

```bash
php artisan vendor:publish --tag=oi-laravel-umami-config
```

Auth is automatic: set `UMAMI_API_KEY` for Umami Cloud (sends `x-umami-api-key`), or
`UMAMI_USERNAME` + `UMAMI_PASSWORD` for self-hosted (cached bearer token from
`POST {base_url}/auth/login`). Self-hosted `UMAMI_BASE_URL` must include the trailing
`/api`. `UMAMI_WEBSITE_ID` is the default site for reporting calls.

Cache: reporting responses cached `cache.ttl` seconds (default 300); token cached
`cache.token_ttl` seconds (default 3600). Keys are prefixed with `cache.prefix`.

## Usage

Call via the `Umami` facade (`OiLab\OiLaravelUmami\Facades\Umami`) or inject
`OiLab\OiLaravelUmami\Client`.

```php
use OiLab\OiLaravelUmami\Facades\Umami;

// Reporting — optional ($websiteId, array $options, bool $fresh).
// $options accepts startAt/endAt (Carbon|DateTimeInterface|string|ms), unit, timezone,
// and Umami filters. Range defaults to the last 7 days.
Umami::stats();                         // WebsiteStatsData
Umami::activeVisitors();                // ActiveVisitorsData
Umami::pageviews();                     // PageviewsData
Umami::metrics(options: ['type' => 'url']); // Collection<MetricData>
Umami::stats(fresh: true);              // bypass cache

// Websites (not cached)
Umami::websites();                      // Collection<WebsiteData>
Umami::website($id);                    // WebsiteData
Umami::createWebsite(['name' => '...', 'domain' => '...']);
Umami::updateWebsite($id, ['name' => '...']);
Umami::deleteWebsite($id);              // bool

// Users (admin)
Umami::users();                         // Collection<UserData>
Umami::createUser(['username' => '...', 'password' => '...']);
Umami::updateUser($id, [...]);
Umami::deleteUser($id);                 // bool

// Escape hatch for unwrapped endpoints
Umami::get('event-data/fields', ['websiteId' => $id]);
```

## DTOs (namespace `OiLab\OiLaravelUmami\Data`)

- `WebsiteStatsData` { pageviews, visitors, visits, bounces, totaltime: `StatMetricData` }
- `StatMetricData` { value: int, prev: ?int }
- `ActiveVisitorsData` { visitors: int } — use `::fromResponse()` for normalization
- `PageviewsData` { pageviews: `DataPointData[]`, sessions: `DataPointData[]` }
- `DataPointData` { x: string, y: int }
- `MetricData` { x: ?string, y: int }
- `WebsiteData` { id, name, domain?, shareId?, resetAt?, userId?, teamId?, createdAt?, updatedAt?, deletedAt? }
- `UserData` { id, username, role?, createdAt?, updatedAt? }

## Errors

HTTP failures throw `Illuminate\Http\Client\RequestException`. Missing website id or
missing credentials throw `InvalidArgumentException` before any request.

## TypeScript interop

To emit TS interfaces, add `'OiLab\\OiLaravelUmami\\Data'` to `data_namespaces` in
`config/oi-laravel-ts.php`, then run `php artisan oi:gen-ts`.

## Conventions

- Reporting methods are cached; pass `fresh: true` to refresh.
- Resolve the client via the container/facade so config-driven auth and caching apply.
- After changing the package, update `resources/stubs/ai-skill.md` and run
  `composer sync-ai-skills` (or `php artisan oi:skills oilab-laravel-umami --project` in a host app).
