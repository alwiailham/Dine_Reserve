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
    // Daftar kolom yang boleh diisi secara massal
    protected $fillable = [
        'reservation_id',
        'changed_by',
        'old_status',
        'new_status',
        'notes',
    ];

    // Relasi: riwayat ini milik satu reservasi tertentu
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    // Relasi: pengguna (pelanggan atau admin) yang melakukan perubahan status
    public function changedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
