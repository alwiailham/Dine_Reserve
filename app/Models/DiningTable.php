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
    // Konstanta status meja (hanya 'available' yang dapat dipesan pelanggan)
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_MAINTENANCE = 'maintenance';
    public const STATUS_INACTIVE = 'inactive';

    // Daftar pilihan lokasi meja yang valid
    public const LOCATIONS = ['Indoor', 'Outdoor', 'VIP'];

    // Daftar kolom yang boleh diisi secara massal
    protected $fillable = [
        'table_number',
        'capacity',
        'location',
        'status',
    ];

    // Memastikan kapasitas selalu bertipe integer
    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    // Relasi many-to-many: satu meja dapat memiliki banyak fitur melalui tabel pivot dining_table_features
    public function features(): BelongsToMany
    {
        return $this->belongsToMany(TableFeature::class, 'dining_table_features')
            ->withTimestamps();
    }

    // Relasi: satu meja dapat memiliki banyak riwayat reservasi
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // Query scope: mengambil hanya meja yang statusnya aktif/tersedia untuk dipesan
    public function scopeAvailableForBooking(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    // Accessor: mengubah kode status menjadi label Bahasa Indonesia untuk ditampilkan di UI
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'Tersedia',
            self::STATUS_MAINTENANCE => 'Perawatan',
            self::STATUS_INACTIVE => 'Nonaktif',
            default => ucfirst($this->status),
        };
    }

    // Accessor: menentukan warna badge Bootstrap sesuai status meja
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
