<?php

namespace OiLab\OiLaravelUmami\Data;

use Spatie\LaravelData\Data;

class StatMetricData extends Data
{
    public function __construct(
        public int $value,
        public ?int $prev = null,
    ) {}
}
