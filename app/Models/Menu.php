<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Model Menu merepresentasikan item katalog makanan/minuman.
 * Hanya berfungsi sebagai informasi katalog (bukan keranjang belanja).
 */
class Menu extends Model
{
    // Konstanta status ketersediaan menu
    public const AVAILABILITY_AVAILABLE = 'available';
    public const AVAILABILITY_UNAVAILABLE = 'unavailable';

    // Daftar kolom yang boleh diisi secara massal
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'availability',
        'is_featured',
    ];

    // Konversi tipe data harga ke desimal 2 angka dan is_featured ke boolean
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
        ];
    }

    // Relasi: setiap menu dimiliki oleh satu kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Query scope: filter hanya menu yang berstatus tersedia
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('availability', self::AVAILABILITY_AVAILABLE);
    }

    // Query scope: filter hanya menu unggulan untuk halaman Home
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    // Mengecek apakah menu saat ini tersedia
    public function isAvailable(): bool
    {
        return $this->availability === self::AVAILABILITY_AVAILABLE;
    }

    // Accessor: memformat harga menjadi format Rupiah (contoh: Rp 50.000)
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    // Accessor: mengembalikan URL gambar (mendukung URL eksternal maupun file lokal di storage)
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return Storage::url($this->image);
    }
}
