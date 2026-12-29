<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Model TableFeature untuk fasilitas tambahan pada meja restoran.
 */
class TableFeature extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function tables(): BelongsToMany
    {
        return $this->belongsToMany(DiningTable::class, 'dining_table_features')
            ->withTimestamps();
    }
}
