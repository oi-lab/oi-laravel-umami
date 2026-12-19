# Changelog

All notable changes to `oi-lab/oi-laravel-umami` will be documented in this file.

## [1.1.0] - 2026-12-19

### Added

- The skill is declared in `extra.oi-lab.skills`, so `oi:skills` from
  `oi-lab/oi-laravel-development` can discover and install it.

### Removed

- `php artisan oi:install-ai-skill` is gone. Many oi-lab packages declared a
  command of that very name, and Laravel keeps only the last one registered:
  in an application with several of them, the command installed another
  package's skill. Install the skill with `php artisan oi:skills oilab-laravel-umami --project`
  from `oi-lab/oi-laravel-development`, which discovers every oi-lab skill.

## [1.0.0] - 2026-06-28

### Added

- `Client` wrapping the Umami analytics REST API with a `Umami` facade and container
  singleton.
- Dual authentication: `x-umami-api-key` header (Umami Cloud) or cached bearer token from
  `POST /auth/login` (self-hosted).
- Reporting methods with response caching: `stats()`, `activeVisitors()`, `pageviews()`,
  `metrics()`, plus a `fresh` flag and flexible date options (Carbon / string / epoch ms).
- Website management: `websites()`, `website()`, `createWebsite()`, `updateWebsite()`,
  `deleteWebsite()`.
- User management: `users()`, `user()`, `createUser()`, `updateUser()`, `deleteUser()`.
- Typed `spatie/laravel-data` DTOs under `OiLab\OiLaravelUmami\Data`, consumable by
  `oi-laravel-ts` for TypeScript generation.
- Configuration, documentation tree, and the `oilab-laravel-umami` AI assistant skill.
- PHP 8.2–8.4 and Laravel 11–13 support. 20 Pest tests.
