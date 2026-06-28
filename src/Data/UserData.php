<?php

namespace OiLab\OiLaravelUmami\Data;

use Spatie\LaravelData\Data;

class UserData extends Data
{
    public function __construct(
        public string $id,
        public string $username,
        public ?string $role = null,
        public ?string $createdAt = null,
        public ?string $updatedAt = null,
    ) {}
}
