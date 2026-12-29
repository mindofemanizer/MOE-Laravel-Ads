<?php

declare(strict_types=1);

return [
    'connection' => env('MOE_ADS_CONNECTION'),
    'table' => 'ads',
    'model' => \Moe\Ads\Models\Ad::class,
];
