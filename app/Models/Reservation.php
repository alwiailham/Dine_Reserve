<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model Reservation merepresentasikan pemesanan satu meja restoran.
 * Status yang memblokir meja: pending, confirmed, seated.
 * Reservasi wajib melewati pembayaran DP dan verifikasi admin sebelum confirmed.
 */
class Reservation extends Model
{
    // Konstanta seluruh status reservasi yang didukung sistem
    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_SEATED = 'seated';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_EXPIRED = 'expired';

    /**
     * Daftar status yang dianggap masih mengunci/memblokir slot meja
     * agar tidak bisa dipesan pelanggan lain pada waktu yang bertabrakan.
     */
    public const BLOCKING_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_SEATED,
    ];

    /**
     * Peta transisi status yang valid untuk mencegah perubahan status tidak masuk akal
     * (contoh: reservasi yang sudah 'completed' tidak bisa kembali ke 'pending').
     *
     * @var array<string, array<int, string>>
     */
    public const ALLOWED_TRANSITIONS = [
        self::STATUS_PENDING => [
            self::STATUS_CONFIRMED,
            self::STATUS_REJECTED,
            self::STATUS_CANCELLED,
            self::STATUS_EXPIRED,
        ],
        self::STATUS_CONFIRMED => [
            self::STATUS_SEATED,
            self::STATUS_CANCELLED,
            self::STATUS_REJECTED,
        ],
        self::STATUS_SEATED => [
            self::STATUS_COMPLETED,
        ],
        self::STATUS_COMPLETED => [],
        self::STATUS_CANCELLED => [],
        self::STATUS_REJECTED => [],
        self::STATUS_EXPIRED => [],
    ];

    // Daftar kolom yang boleh diisi secara massal
    protected $fillable = [
        'user_id',
        'dining_table_id',
        'booking_code',
        'reservation_date',
        'start_time',
        'end_time',
        'guest_count',
        'dp_amount',
        'status',
        'customer_notes',
        'admin_notes',
    ];

    // Konversi tipe data otomatis untuk tanggal, jumlah tamu, dan nominal DP
    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'guest_count' => 'integer',
            'dp_amount' => 'decimal:2',
        ];
    }

    // Relasi: reservasi dimiliki oleh satu pelanggan (User)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: satu reservasi menggunakan tepat satu meja restoran
    public function diningTable(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class);
    }

    // Relasi: seluruh riwayat upload pembayaran DP (diurutkan dari yang terbaru)
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    // Relasi: mengambil satu pembayaran DP terakhir untuk pengecekan status terkini
    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    // Relasi: audit trail seluruh perubahan status reservasi
    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReservationStatusHistory::class)->latest();
    }

    // Mengecek apakah perubahan dari status saat ini ke $newStatus diizinkan
    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = self::ALLOWED_TRANSITIONS[$this->status] ?? [];

        return in_array($newStatus, $allowed, true);
    }

    // Mengecek apakah reservasi ini masih memblokir jadwal meja
    public function isBlocking(): bool
    {
        return in_array($this->status, self::BLOCKING_STATUSES, true);
    }

    // Mengecek apakah reservasi sudah memiliki pembayaran DP yang terverifikasi admin
    public function hasVerifiedPayment(): bool
    {
        return $this->payments()
            ->where('payment_status', Payment::STATUS_VERIFIED)
            ->exists();
    }

    // Accessor: memformat nominal DP menjadi format Rupiah
    public function getFormattedDpAmountAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->dp_amount, 0, ',', '.');
    }

    // Accessor: menampilkan rentang jam kunjungan dalam format HH:MM - HH:MM WIB
    public function getTimeRangeAttribute(): string
    {
        return substr($this->start_time, 0, 5) . ' - ' . substr($this->end_time, 0, 5) . ' WIB';
    }

    // Accessor: mengubah status menjadi label Bahasa Indonesia untuk tampilan UI
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu DP / Verifikasi',
            self::STATUS_CONFIRMED => 'Dikonfirmasi',
            self::STATUS_SEATED => 'Sudah Datang',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            default => ucfirst($this->status),
        };
    }

    // Accessor: menentukan kelas warna badge Bootstrap berdasarkan status reservasi
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-warning text-dark',
            self::STATUS_CONFIRMED => 'bg-success',
            self::STATUS_SEATED => 'bg-primary',
            self::STATUS_COMPLETED => 'bg-secondary',
            self::STATUS_CANCELLED => 'bg-dark',
            self::STATUS_REJECTED => 'bg-danger',
            self::STATUS_EXPIRED => 'bg-secondary',
            default => 'bg-light text-dark',
        };
    }
}
