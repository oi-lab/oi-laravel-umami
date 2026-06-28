<?php

namespace OiLab\OiLaravelUmami;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use OiLab\OiLaravelUmami\Data\ActiveVisitorsData;
use OiLab\OiLaravelUmami\Data\MetricData;
use OiLab\OiLaravelUmami\Data\PageviewsData;
use OiLab\OiLaravelUmami\Data\UserData;
use OiLab\OiLaravelUmami\Data\WebsiteData;
use OiLab\OiLaravelUmami\Data\WebsiteStatsData;

class Client
{
    public function __construct(
        public string $baseUrl,
        public ?string $apiKey = null,
        public ?string $username = null,
        public ?string $password = null,
        public ?string $defaultWebsiteId = null,
        public string $timezone = 'UTC',
        public string $cachePrefix = 'umami',
        public int $cacheTtl = 300,
        public int $tokenCacheTtl = 3600,
    ) {}

    /**
     * Summary statistics (pageviews, visitors, visits, bounces, total time).
     *
     * @param  array<string, mixed>  $options
     */
    public function stats(?string $websiteId = null, array $options = [], bool $fresh = false): WebsiteStatsData
    {
        return WebsiteStatsData::from(
            $this->report($this->resolveWebsiteId($websiteId), 'stats', $options, $fresh)
        );
    }

    /**
     * Number of visitors currently active on the website.
     */
    public function activeVisitors(?string $websiteId = null, bool $fresh = false): ActiveVisitorsData
    {
        $websiteId = $this->resolveWebsiteId($websiteId);
        $key = "{$this->cachePrefix}:active:{$websiteId}";

        if ($fresh) {
            Cache::forget($key);
        }

        $payload = Cache::remember($key, $this->cacheTtl, function () use ($websiteId): array {
            return $this->pendingRequest()
                ->get("websites/{$websiteId}/active")
                ->throw()
                ->json() ?? [];
        });

        return ActiveVisitorsData::fromResponse($payload);
    }

    /**
     * Pageviews and sessions time series.
     *
     * @param  array<string, mixed>  $options
     */
    public function pageviews(?string $websiteId = null, array $options = [], bool $fresh = false): PageviewsData
    {
        return PageviewsData::from(
            $this->report($this->resolveWebsiteId($websiteId), 'pageviews', $options, $fresh)
        );
    }

    /**
     * Aggregated metrics for a dimension (url, referrer, browser, os, device, country, …).
     *
     * @param  array<string, mixed>  $options
     * @return Collection<int, MetricData>
     */
    public function metrics(?string $websiteId = null, array $options = [], bool $fresh = false): Collection
    {
        $options = array_merge(['type' => 'url'], $options);

        $rows = $this->report($this->resolveWebsiteId($websiteId), 'metrics', $options, $fresh);

        return collect($rows)->map(fn (array $row): MetricData => MetricData::from($row));
    }

    /**
     * List every website the authenticated account can access.
     *
     * @param  array<string, mixed>  $options
     * @return Collection<int, WebsiteData>
     */
    public function websites(array $options = []): Collection
    {
        $payload = $this->pendingRequest()->get('websites', $options)->throw()->json() ?? [];

        return collect($payload['data'] ?? $payload)
            ->map(fn (array $row): WebsiteData => WebsiteData::from($row));
    }

    public function website(string $websiteId): WebsiteData
    {
        return WebsiteData::from(
            $this->pendingRequest()->get("websites/{$websiteId}")->throw()->json() ?? []
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createWebsite(array $data): WebsiteData
    {
        return WebsiteData::from(
            $this->pendingRequest()->post('websites', $data)->throw()->json() ?? []
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateWebsite(string $websiteId, array $data): WebsiteData
    {
        return WebsiteData::from(
            $this->pendingRequest()->post("websites/{$websiteId}", $data)->throw()->json() ?? []
        );
    }

    public function deleteWebsite(string $websiteId): bool
    {
        return $this->pendingRequest()->delete("websites/{$websiteId}")->throw()->successful();
    }

    /**
     * @return Collection<int, UserData>
     */
    public function users(): Collection
    {
        $payload = $this->pendingRequest()->get('users')->throw()->json() ?? [];

        return collect($payload['data'] ?? $payload)
            ->map(fn (array $row): UserData => UserData::from($row));
    }

    public function user(string $userId): UserData
    {
        return UserData::from(
            $this->pendingRequest()->get("users/{$userId}")->throw()->json() ?? []
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createUser(array $data): UserData
    {
        return UserData::from(
            $this->pendingRequest()->post('users', $data)->throw()->json() ?? []
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateUser(string $userId, array $data): UserData
    {
        return UserData::from(
            $this->pendingRequest()->post("users/{$userId}", $data)->throw()->json() ?? []
        );
    }

    public function deleteUser(string $userId): bool
    {
        return $this->pendingRequest()->delete("users/{$userId}")->throw()->successful();
    }

    /**
     * Escape hatch for any Umami endpoint not wrapped by a dedicated method.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    public function get(string $path, array $query = []): array
    {
        return $this->pendingRequest()->get(ltrim($path, '/'), $query)->throw()->json() ?? [];
    }

    /**
     * Fetch (and cache) a website reporting endpoint.
     *
     * @param  array<string, mixed>  $options
     * @return array<int|string, mixed>
     */
    protected function report(string $websiteId, string $part, array $options, bool $fresh): array
    {
        $query = $this->buildReportQuery($options);
        $key = "{$this->cachePrefix}:report:{$websiteId}:{$part}:".md5((string) json_encode($query));

        if ($fresh) {
            Cache::forget($key);
        }

        return Cache::remember($key, $this->cacheTtl, function () use ($websiteId, $part, $query): array {
            return $this->pendingRequest()
                ->get("websites/{$websiteId}/{$part}", $query)
                ->throw()
                ->json() ?? [];
        });
    }

    /**
     * Normalize reporting options, translating dates to epoch milliseconds.
     *
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     */
    protected function buildReportQuery(array $options): array
    {
        $startAt = $options['startAt'] ?? $options['start_at'] ?? Carbon::now()->subDays(7);
        $endAt = $options['endAt'] ?? $options['end_at'] ?? Carbon::now();

        unset($options['start_at'], $options['end_at']);

        return array_merge([
            'unit' => 'day',
            'timezone' => $this->timezone,
        ], $options, [
            'startAt' => $this->toMilliseconds($startAt),
            'endAt' => $this->toMilliseconds($endAt),
        ]);
    }

    protected function toMilliseconds(mixed $value): int
    {
        if (is_numeric($value)) {
            return (int) $value;
        }

        return Carbon::parse($value)->getTimestampMs();
    }

    protected function resolveWebsiteId(?string $websiteId): string
    {
        $websiteId ??= $this->defaultWebsiteId;

        if (empty($websiteId)) {
            throw new InvalidArgumentException(
                'No Umami website id provided. Pass one explicitly or set UMAMI_WEBSITE_ID.'
            );
        }

        return $websiteId;
    }

    protected function pendingRequest(): PendingRequest
    {
        $request = Http::baseUrl(rtrim($this->baseUrl, '/'))->acceptJson();

        if (! empty($this->apiKey)) {
            return $request->withHeaders(['x-umami-api-key' => $this->apiKey]);
        }

        return $request->withToken($this->token());
    }

    protected function token(): string
    {
        if (empty($this->username) || empty($this->password)) {
            throw new InvalidArgumentException(
                'Umami authentication requires either an API key or a username and password.'
            );
        }

        return Cache::remember("{$this->cachePrefix}:token", $this->tokenCacheTtl, function (): string {
            $response = Http::baseUrl(rtrim($this->baseUrl, '/'))
                ->acceptJson()
                ->post('auth/login', [
                    'username' => $this->username,
                    'password' => $this->password,
                ])
                ->throw();

            return (string) $response->json('token');
        });
    }
}
