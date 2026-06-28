<?php

namespace OiLab\OiLaravelUmami\Data;

use Spatie\LaravelData\Data;

class MetricData extends Data
{
    public function __construct(
        public ?string $x,
        public int $y,
    ) {}
}
