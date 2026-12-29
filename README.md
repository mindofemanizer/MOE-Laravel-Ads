# MOE Laravel Ads

Package manajemen **iklan / banner** reusable untuk Laravel dalam ekosistem **MOE**. Mendukung penempatan (`placement`), jadwal tayang (`start_date`–`end_date`), anggaran (`budget`), serta pencatatan **impressions** & **clicks**.

## Persyaratan

- PHP `^8.3`
- Laravel `11` / `12` / `13` (`illuminate/*`)

## Instalasi

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/mindofemanizer/MOE-Laravel-Ads.git"
        }
    ]
}
```

```bash
composer require moe/laravel-ads:^1.0
php artisan vendor:publish --provider="Moe\Ads\AdsServiceProvider" --tag=moe-ads-config
php artisan vendor:publish --provider="Moe\Ads\AdsServiceProvider" --tag=moe-ads-migrations
php artisan migrate
```

## Cara Pakai

```php
use Moe\Ads\Facades\Ads;

// Ambil iklan aktif untuk slot tertentu
$banners = Ads::activeForPlacement('home_hero');

// Catat tayangan & klik
Ads::recordImpression($ad);
Ads::recordClick($ad);
```

## Pengujian & Analisis Statis

```bash
composer test
composer analyse
```

## Lisensi

MIT — dibuat oleh **MindOfEmanizer**.
