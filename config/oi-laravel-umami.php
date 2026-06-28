<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Umami API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL of the Umami API. For Umami Cloud use the default below.
    | For a self-hosted instance, point this at your installation's API root,
    | including the trailing "/api" (e.g. https://stats.example.com/api).
    |
    */
    'base_url' => env('UMAMI_BASE_URL', env('UMAMI_URL', 'https://api.umami.is/v1')),

    /*
    |--------------------------------------------------------------------------
    | API Key (Umami Cloud)
    |--------------------------------------------------------------------------
    |
    | When set, requests authenticate with the "x-umami-api-key" header and no
    | login round-trip is performed. This is the recommended approach for
    | Umami Cloud. Leave null to use username/password authentication.
    |
    */
    'api_key' => env('UMAMI_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Username / Password (self-hosted)
    |--------------------------------------------------------------------------
    |
    | Used to obtain a bearer token via POST {base_url}/auth/login when no
    | API key is configured. The token is cached (see cache.token_ttl).
    |
    */
    'username' => env('UMAMI_USERNAME'),
    'password' => env('UMAMI_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Default Website ID
    |--------------------------------------------------------------------------
    |
    | The website (site) UUID used by reporting methods when none is passed
    | explicitly. Find it in your Umami dashboard under website settings.
    |
    */
    'website_id' => env('UMAMI_WEBSITE_ID'),

    /*
    |--------------------------------------------------------------------------
    | Timezone
    |--------------------------------------------------------------------------
    |
    | Default timezone sent with reporting queries. Defaults to the app
    | timezone, falling back to UTC.
    |
    */
    'timezone' => env('UMAMI_TIMEZONE', env('APP_TIMEZONE', 'UTC')),

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    |
    | "ttl" caches reporting responses (stats, pageviews, metrics, active) in
    | seconds. "token_ttl" caches the bearer token for self-hosted auth.
    | "prefix" namespaces every cache key the client writes.
    |
    */
    'cache' => [
        'prefix' => env('UMAMI_CACHE_PREFIX', 'umami'),
        'ttl' => (int) env('UMAMI_CACHE_TTL', 300),
        'token_ttl' => (int) env('UMAMI_TOKEN_CACHE_TTL', 3600),
    ],
];
