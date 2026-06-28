<?php

use OiLab\OiLaravelUmami\Data\ActiveVisitorsData;
use OiLab\OiLaravelUmami\Data\DataPointData;
use OiLab\OiLaravelUmami\Data\PageviewsData;
use OiLab\OiLaravelUmami\Data\StatMetricData;
use OiLab\OiLaravelUmami\Data\WebsiteStatsData;

it('casts nested stat metrics from an array', function () {
    $stats = WebsiteStatsData::from([
        'pageviews' => ['value' => 100, 'prev' => 80],
        'visitors' => ['value' => 50, 'prev' => 40],
        'visits' => ['value' => 60, 'prev' => 55],
        'bounces' => ['value' => 10, 'prev' => 12],
        'totaltime' => ['value' => 1234, 'prev' => 1000],
    ]);

    expect($stats->pageviews)->toBeInstanceOf(StatMetricData::class)
        ->and($stats->pageviews->value)->toBe(100)
        ->and($stats->pageviews->prev)->toBe(80)
        ->and($stats->totaltime->value)->toBe(1234);
});

it('normalizes active visitors from an object payload', function () {
    expect(ActiveVisitorsData::fromResponse(['x' => 5])->visitors)->toBe(5)
        ->and(ActiveVisitorsData::fromResponse(['visitors' => 9])->visitors)->toBe(9);
});

it('normalizes active visitors from a single-element list', function () {
    expect(ActiveVisitorsData::fromResponse([['x' => 7]])->visitors)->toBe(7)
        ->and(ActiveVisitorsData::fromResponse([])->visitors)->toBe(0);
});

it('casts pageview series into data points', function () {
    $pageviews = PageviewsData::from([
        'pageviews' => [['x' => '2024-01-01 00:00:00', 'y' => 5]],
        'sessions' => [['x' => '2024-01-01 00:00:00', 'y' => 3]],
    ]);

    expect($pageviews->pageviews)->toHaveCount(1)
        ->and($pageviews->pageviews[0])->toBeInstanceOf(DataPointData::class)
        ->and($pageviews->pageviews[0]->y)->toBe(5)
        ->and($pageviews->sessions[0]->y)->toBe(3);
});
