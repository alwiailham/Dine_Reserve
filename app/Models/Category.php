<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Category untuk pengelompokan katalog menu makanan/minuman.
 */
class Category extends Model
{
    // Daftar kolom yang diizinkan untuk pengisian massal
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    // Memastikan nilai is_active selalu bertipe boolean (true/false)
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relasi: satu kategori dapat memiliki banyak item menu
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    // Query scope: mengambil hanya kategori yang sedang aktif
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
