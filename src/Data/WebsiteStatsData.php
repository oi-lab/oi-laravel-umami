<?php

namespace OiLab\OiLaravelUmami\Data;

use Spatie\LaravelData\Data;

class WebsiteStatsData extends Data
{
    public function __construct(
        public StatMetricData $pageviews,
        public StatMetricData $visitors,
        public StatMetricData $visits,
        public StatMetricData $bounces,
        public StatMetricData $totaltime,
    ) {}
}
