<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model User digunakan bersama oleh admin dan customer,
 * dibedakan melalui kolom role ('admin' atau 'customer').
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Konstanta peran (role) pengguna agar tidak menulis string mentah berulang kali
    public const ROLE_ADMIN = 'admin';
    public const ROLE_CUSTOMER = 'customer';

    // Daftar kolom yang boleh diisi secara massal (mass assignment)
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
    ];

    // Kolom sensitif yang disembunyikan saat model dikonversi ke array/JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Konversi tipe data otomatis: password otomatis di-hash oleh Laravel
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi: satu pengguna (pelanggan) dapat memiliki banyak reservasi
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // Relasi: daftar riwayat perubahan status reservasi yang dilakukan pengguna ini
    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReservationStatusHistory::class, 'changed_by');
    }

    // Relasi: daftar pembayaran DP yang diverifikasi oleh admin ini
    public function verifiedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }

    // Mengecek apakah pengguna memiliki peran admin
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    // Mengecek apakah pengguna memiliki peran customer (pelanggan)
    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }
}
