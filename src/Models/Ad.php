<?php

declare(strict_types=1);

namespace Moe\Ads\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $client_name
 * @property string|null $image_url
 * @property string|null $link_url
 * @property string|null $placement
 * @property string $status
 * @property string $budget
 * @property int $impressions
 * @property int $clicks
 * @property string|null $created_by
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 */
class Ad extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_ENDED = 'ended';

    /** @var list<string> */
    protected $fillable = [
        'title',
        'client_name',
        'image_url',
        'link_url',
        'placement',
        'status',
        'budget',
        'impressions',
        'clicks',
        'created_by',
        'start_date',
        'end_date',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'budget' => 'decimal:2',
        'impressions' => 'integer',
        'clicks' => 'integer',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function getTable(): string
    {
        $table = config('moe-ads.table');

        return is_string($table) && $table !== '' ? $table : 'ads';
    }

    public function getConnectionName(): ?string
    {
        $connection = config('moe-ads.connection');

        return is_string($connection) && $connection !== ''
            ? $connection
            : parent::getConnectionName();
    }

    /**
     * @param Builder<static> $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        $now = now();

        return $query->where('status', self::STATUS_ACTIVE)
            ->where(fn (Builder $q) => $q->whereNull('start_date')->orWhere('start_date', '<=', $now))
            ->where(fn (Builder $q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $now));
    }

    /**
     * @param Builder<static> $query
     * @return Builder<static>
     */
    public function scopeForPlacement(Builder $query, string $placement): Builder
    {
        return $query->where('placement', $placement);
    }

    public function ctr(): float
    {
        if ($this->impressions === 0) {
            return 0.0;
        }

        return round(($this->clicks / $this->impressions) * 100, 2);
    }
}
