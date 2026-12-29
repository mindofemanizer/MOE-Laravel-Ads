<?php

declare(strict_types=1);

use Moe\Ads\Facades\Ads;
use Moe\Ads\Models\Ad;

it('returns only active ads within schedule for a placement', function () {
    Ad::query()->create([
        'title' => 'Active Hero',
        'placement' => 'home_hero',
        'status' => Ad::STATUS_ACTIVE,
        'start_date' => now()->subDay(),
        'end_date' => now()->addDay(),
    ]);

    Ad::query()->create([
        'title' => 'Expired Hero',
        'placement' => 'home_hero',
        'status' => Ad::STATUS_ACTIVE,
        'start_date' => now()->subWeek(),
        'end_date' => now()->subDay(),
    ]);

    Ad::query()->create([
        'title' => 'Draft Hero',
        'placement' => 'home_hero',
        'status' => Ad::STATUS_DRAFT,
    ]);

    $result = Ads::activeForPlacement('home_hero');

    expect($result)->toHaveCount(1)
        ->and($result->first()->title)->toBe('Active Hero');
});

it('tracks impressions, clicks, and calculates ctr', function () {
    $ad = Ad::query()->create([
        'title' => 'Promo',
        'placement' => 'sidebar',
        'status' => Ad::STATUS_ACTIVE,
    ]);

    Ads::recordImpression($ad);
    Ads::recordImpression($ad);
    Ads::recordClick($ad);
    $ad->refresh();

    expect($ad->impressions)->toBe(2)
        ->and($ad->clicks)->toBe(1)
        ->and($ad->ctr())->toBe(50.0);
});
