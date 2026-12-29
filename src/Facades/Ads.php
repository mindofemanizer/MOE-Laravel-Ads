<?php

declare(strict_types=1);

namespace Moe\Ads\Facades;

use Illuminate\Support\Facades\Facade;
use Moe\Ads\AdService;

/**
 * @method static \Illuminate\Database\Eloquent\Collection<int, \Moe\Ads\Models\Ad> activeForPlacement(string $placement)
 * @method static void recordImpression(\Moe\Ads\Models\Ad $ad)
 * @method static void recordClick(\Moe\Ads\Models\Ad $ad)
 *
 * @see AdService
 */
class Ads extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AdService::class;
    }
}
