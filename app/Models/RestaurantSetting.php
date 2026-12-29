<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Model RestaurantSetting menyimpan konfigurasi tunggal restoran:
 * identitas, kontak, jam operasional, durasi reservasi, DP, rekening, dan kebijakan.
 */
class RestaurantSetting extends Model
{
    // Daftar kolom konfigurasi yang boleh diperbarui admin
    protected $fillable = [
        'restaurant_name',
        'description',
        'address',
        'phone',
        'email',
        'opening_time',
        'closing_time',
        'reservation_duration_minutes',
        'dp_amount',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'qris_image',
        'cancellation_hours_before',
        'cancellation_policy',
        'maps_url',
    ];

    // Konversi tipe data angka agar perhitungan durasi, DP, dan batas pembatalan akurat
    protected function casts(): array
    {
        return [
            'reservation_duration_minutes' => 'integer',
            'dp_amount' => 'decimal:2',
            'cancellation_hours_before' => 'integer',
        ];
    }

    /**
     * Mengambil konfigurasi restoran yang aktif (atau membuat nilai default di memori
     * jika tabel belum di-seed sehingga halaman tidak error).
     */
    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'restaurant_name' => 'DineReserve',
            'description' => 'Restoran modern minimalis dengan pengalaman bersantap nyaman dan reservasi meja online yang mudah.',
            'address' => 'Jl. Contoh Restoran No. 123, Kota (Perbarui melalui Pengaturan Admin)',
            'phone' => '0812-0000-0000',
            'email' => 'halo@dinereserve.test',
            'opening_time' => '10:00:00',
            'closing_time' => '22:00:00',
            'reservation_duration_minutes' => 120,
            'dp_amount' => 50000,
            'bank_name' => 'Bank Contoh (BCA)',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => 'DineReserve Restoran',
            'cancellation_hours_before' => 2,
            'cancellation_policy' => 'Pembatalan oleh pelanggan dapat dilakukan minimal 2 jam sebelum jadwal reservasi. DP yang sudah diverifikasi mengikuti kebijakan pengembalian restoran.',
        ]);
    }

    // Accessor: memformat nominal DP standar ke format Rupiah
    public function getFormattedDpAmountAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->dp_amount, 0, ',', '.');
    }

    // Accessor: menampilkan jam operasional dalam format HH:MM - HH:MM WIB
    public function getOperatingHoursAttribute(): string
    {
        return substr($this->opening_time, 0, 5) . ' - ' . substr($this->closing_time, 0, 5) . ' WIB';
    }

    // Accessor: mengembalikan URL gambar QRIS jika sudah diunggah admin
    public function getQrisImageUrlAttribute(): ?string
    {
        if (! $this->qris_image) {
            return null;
        }

        return Storage::url($this->qris_image);
    }
}
