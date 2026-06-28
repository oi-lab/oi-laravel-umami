<?php

namespace OiLab\OiLaravelUmami\Data;

use Spatie\LaravelData\Data;

class ActiveVisitorsData extends Data
{
    public function __construct(
        public int $visitors = 0,
    ) {}

    /**
     * Normalize the Umami "active" endpoint, which may return either a single
     * object ({"x": 5} / {"visitors": 5}) or a single-element list ([{"x": 5}]).
     *
     * @param  array<int|string, mixed>  $data
     */
    public static function fromResponse(array $data): self
    {
        if ($data !== [] && array_is_list($data)) {
            $data = $data[0] ?? [];
        }

        return new self((int) ($data['x'] ?? $data['visitors'] ?? 0));
    }
}
