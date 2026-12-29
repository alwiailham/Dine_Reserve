<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model DiningTable untuk mengelola meja restoran beserta kapasitas,
 * lokasi (Indoor, Outdoor, VIP), status, dan fitur meja.
 */
class DiningTable extends Model
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_MAINTENANCE = 'maintenance';
    public const STATUS_INACTIVE = 'inactive';

    public const LOCATIONS = ['Indoor', 'Outdoor', 'VIP'];

    protected $fillable = [
        'table_number',
        'capacity',
        'location',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(TableFeature::class, 'dining_table_features')
            ->withTimestamps();
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function scopeAvailableForBooking(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'Tersedia',
            self::STATUS_MAINTENANCE => 'Perawatan',
            self::STATUS_INACTIVE => 'Nonaktif',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'bg-success',
            self::STATUS_MAINTENANCE => 'bg-warning text-dark',
            self::STATUS_INACTIVE => 'bg-secondary',
            default => 'bg-light text-dark',
        };
    }
}
