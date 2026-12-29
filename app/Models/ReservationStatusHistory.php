<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model ReservationStatusHistory mencatat setiap perubahan status reservasi
 * untuk kebutuhan audit dan transparansi pelanggan maupun admin.
 */
class ReservationStatusHistory extends Model
{
    protected $fillable = [
        'reservation_id',
        'changed_by',
        'old_status',
        'new_status',
        'notes',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function changedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
