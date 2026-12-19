<img src="./assets/github-preview.png" alt="OI Laravel TypeScript Generator" width="100%" />

# OI Laravel Umami

[![Latest Version on Packagist](https://img.shields.io/packagist/v/oi-lab/oi-laravel-ts.svg)](https://packagist.org/packages/oi-lab/oi-laravel-ts)
[![Total Downloads](https://img.shields.io/packagist/dt/oi-lab/oi-laravel-ts.svg)](https://packagist.org/packages/oi-lab/oi-laravel-ts)
[![Tests](https://img.shields.io/github/actions/workflow/status/oi-lab/oi-laravel-ts/tests.yml?label=tests)](https://github.com/oi-lab/oi-laravel-ts/actions)
[![License](https://img.shields.io/github/license/oi-lab/oi-laravel-ts)](LICENSE)

A typed Laravel wrapper around the [Umami](https://umami.is) analytics REST API. Works
with **Umami Cloud** (API key) and **self-hosted** instances (username/password), caches
reporting responses, and returns [spatie/laravel-data](https://spatie.be/docs/laravel-data)
DTOs — discoverable by [`oi-lab/oi-laravel-ts`](https://github.com/oi-lab) for TypeScript
generation.

## Requirements

- PHP 8.2+
- Laravel 11, 12, or 13
- `spatie/laravel-data` ^4.0

## Installation

```bash
composer require oi-lab/oi-laravel-umami
```

Publish the configuration:

```bash
php artisan vendor:publish --tag=oi-laravel-umami-config
```

## Configuration

Umami Cloud:

```dotenv
UMAMI_BASE_URL=https://api.umami.is/v1
UMAMI_API_KEY=your-api-key
UMAMI_WEBSITE_ID=your-website-uuid
```

Self-hosted (note the trailing `/api`):

```dotenv
UMAMI_BASE_URL=https://stats.example.com/api
UMAMI_USERNAME=admin
UMAMI_PASSWORD=secret
UMAMI_WEBSITE_ID=your-website-uuid
```

When `UMAMI_API_KEY` is set the client sends the `x-umami-api-key` header; otherwise it
logs in with the username/password and caches the bearer token. Reporting responses are
cached (`UMAMI_CACHE_TTL`, default 300s).

## Usage

Use the `Umami` facade or inject `OiLab\OiLaravelUmami\Client`.

### Reporting

```php
use OiLab\OiLaravelUmami\Facades\Umami;
use Illuminate\Support\Carbon;

// Defaults to the configured website and the last 7 days.
$stats = Umami::stats();
$stats->pageviews->value;   // int
$stats->visitors->prev;     // ?int (previous period)

Umami::activeVisitors()->visitors;          // int
Umami::pageviews()->pageviews;              // DataPointData[]
Umami::metrics(options: ['type' => 'url']); // Collection<MetricData>

// Custom range + bypass cache
Umami::stats(websiteId: 'site-uuid', options: [
    'startAt' => Carbon::now()->subMonth(),
    'endAt' => Carbon::now(),
], fresh: true);
```

`startAt` / `endAt` accept `Carbon`, `DateTimeInterface`, date strings, or epoch
milliseconds.

### Websites & users

```php
Umami::websites();                                   // Collection<WebsiteData>
Umami::createWebsite(['name' => 'Site', 'domain' => 'example.com']);
Umami::updateWebsite('site-uuid', ['name' => 'Renamed']);
Umami::deleteWebsite('site-uuid');                   // bool

Umami::users();                                      // Collection<UserData>
Umami::createUser(['username' => 'jane', 'password' => 'secret']);
Umami::deleteUser('user-id');                        // bool
```

## DTOs & TypeScript

Responses are `spatie/laravel-data` objects under `OiLab\OiLaravelUmami\Data`
(`WebsiteStatsData`, `PageviewsData`, `MetricData`, `WebsiteData`, `UserData`, …). To
generate TypeScript interfaces, add the namespace to `config/oi-laravel-ts.php`:

```php
'data_namespaces' => [
    'OiLab\\OiLaravelUmami\\Data',
],
```

then run `php artisan oi:gen-ts`.

## Testing

```bash
composer test
```

## AI Assistant Skills

Install the bundled skill into your app:

```bash
php artisan oi:skills oilab-laravel-umami --project
```

`oi:skills` comes from `oi-lab/oi-laravel-development`, which discovers the skill of
every installed oi-lab package.

This copies `oilab-laravel-umami` into your `.claude/` and `.junie/` skill directories and
updates your root `CLAUDE.md`.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

When contributing:
1. Write tests for new features
2. Ensure all tests pass: `vendor/bin/pest`
3. Follow existing code style
4. Update documentation as needed

## License

This package is open-source software licensed under the [MIT license](LICENSE).

## Credits

**[Olivier Lacombe](https://www.olacombe.com)** - Creator and maintainer

Olivier is a Product & Technology Director based in Montpellier, France, with over 20 years of experience innovating in UX/UI and emerging technologies. He specializes in guiding enterprises toward cutting-edge digital solutions, combining user-centered design with continuous optimization and artificial intelligence integration.

**Projects & Resources:**
- [OI Dev Docs](https://dev.olacombe.com) - Documentation for all Open Source OI Lab packages
- [OnAI](https://onai.olacombe.com) - Training courses and masterclasses on generative AI for businesses
- [Promptr](https://promptr.olacombe.com) - Prompt engineering Management Platform

## Support

For support, please open an issue on the [GitHub repository](https://github.com/oi-lab/oi-laravel-umami/issues).
