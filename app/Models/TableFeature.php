<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Model TableFeature untuk fasilitas tambahan pada meja restoran
 * (contoh: Dekat Jendela, Area Outdoor, Ruang Privat).
 */
class TableFeature extends Model
{
    // Daftar kolom yang boleh diisi secara massal
    protected $fillable = [
        'name',
        'description',
    ];

    // Relasi many-to-many: satu fitur dapat digunakan oleh banyak meja
    public function tables(): BelongsToMany
    {
        return $this->belongsToMany(DiningTable::class, 'dining_table_features')
            ->withTimestamps();
    }
}
