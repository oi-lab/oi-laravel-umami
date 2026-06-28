<?php

namespace OiLab\OiLaravelUmami\Data;

use Spatie\LaravelData\Data;

class WebsiteData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $domain = null,
        public ?string $shareId = null,
        public ?string $resetAt = null,
        public ?string $userId = null,
        public ?string $teamId = null,
        public ?string $createdAt = null,
        public ?string $updatedAt = null,
        public ?string $deletedAt = null,
    ) {}
}
