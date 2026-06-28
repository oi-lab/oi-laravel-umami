# Laravel Umami

Use the `oi-laravel-umami` package to read Umami analytics (stats, active visitors,
pageview/session series, metrics) and manage Umami websites and users from Laravel. It
wraps the Umami REST API and returns typed `spatie/laravel-data` DTOs (under
`OiLab\OiLaravelUmami\Data`) via the `Umami` facade or the injectable `Client`. Auth is
config-driven (`UMAMI_API_KEY` for Cloud, or `UMAMI_USERNAME`/`UMAMI_PASSWORD` for
self-hosted), and reporting responses are cached. The DTOs are consumable by
`oi-laravel-ts` when their namespace is added to `data_namespaces`.

- IMPORTANT: Activate `oilab-laravel-umami` when reading Umami analytics or managing
  Umami websites/users in this Laravel application, or when wiring its DTOs into
  TypeScript generation.
