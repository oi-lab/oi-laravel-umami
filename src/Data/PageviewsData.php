<?php

namespace OiLab\OiLaravelUmami\Data;

use Spatie\LaravelData\Data;

class PageviewsData extends Data
{
    public function __construct(
        /** @var DataPointData[] */
        public array $pageviews,
        /** @var DataPointData[] */
        public array $sessions,
    ) {}
}
