# Changelog

All notable changes to `oi-lab/oi-laravel-umami` will be documented in this file.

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
