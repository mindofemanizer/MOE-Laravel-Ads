<?php

declare(strict_types=1);

namespace Moe\Ads;

use Illuminate\Database\Eloquent\Collection;
use Moe\Ads\Models\Ad;

class AdService
{
    /**
     * @return Collection<int, Ad>
     */
    public function activeForPlacement(string $placement): Collection
    {
        $modelClass = config('moe-ads.model', Ad::class);

        return $modelClass::query()
            ->active()
            ->forPlacement($placement)
            ->get();
    }

    public function recordImpression(Ad $ad): void
    {
        $ad->increment('impressions');
    }

    public function recordClick(Ad $ad): void
    {
        $ad->increment('clicks');
    }
}
