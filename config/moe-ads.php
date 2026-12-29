<?php

declare(strict_types=1);

return [
    'load_migrations' => (bool) env('MOE_ADS_LOAD_MIGRATIONS', true),
    'connection' => env('MOE_ADS_CONNECTION'),
    'table' => 'ads',
    'model' => \Moe\Ads\Models\Ad::class,
];
