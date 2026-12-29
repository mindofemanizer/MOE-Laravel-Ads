<?php

declare(strict_types=1);

namespace Moe\Ads;

use Illuminate\Support\ServiceProvider;

class AdsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/moe-ads.php', 'moe-ads');
        $this->app->singleton(AdService::class);
    }

    public function boot(): void
    {
        if (config('moe-ads.load_migrations', true)) {
            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/moe-ads.php' => config_path('moe-ads.php'),
            ], 'moe-ads-config');

            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'moe-ads-migrations');
        }
    }
}
