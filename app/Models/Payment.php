<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Payment mencatat pembayaran DP manual oleh pelanggan
 * beserta bukti transfer dan status verifikasi dari admin.
 */
class Payment extends Model
{
    // Konstanta metode pembayaran DP yang tersedia
    public const METHOD_BANK_TRANSFER = 'bank_transfer';
    public const METHOD_QRIS = 'qris';
    public const METHOD_E_WALLET = 'e_wallet';

    // Konstanta status verifikasi pembayaran DP
    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_WAITING_VERIFICATION = 'waiting_verification';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';

    // Daftar kolom yang boleh diisi secara massal
    protected $fillable = [
        'reservation_id',
        'amount',
        'payment_method',
        'sender_name',
        'proof_image',
        'payment_status',
        'paid_at',
        'verified_by',
        'verified_at',
        'verification_notes',
    ];

    // Konversi tipe data nominal dan timestamp pembayaran/verifikasi
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    // Relasi: setiap record pembayaran DP terkait ke satu reservasi
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    // Relasi: admin yang memverifikasi bukti pembayaran DP ini
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Accessor: memformat nominal DP ke format Rupiah
    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->amount, 0, ',', '.');
    }

    // Accessor: mengubah kode metode pembayaran menjadi label yang mudah dibaca
    public function getMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            self::METHOD_BANK_TRANSFER => 'Transfer Bank',
            self::METHOD_QRIS => 'QRIS',
            self::METHOD_E_WALLET => 'E-Wallet',
            default => ucfirst(str_replace('_', ' ', $this->payment_method)),
        };
    }

    // Accessor: mengubah status pembayaran menjadi label Bahasa Indonesia
    public function getStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            self::STATUS_UNPAID => 'Belum Bayar',
            self::STATUS_WAITING_VERIFICATION => 'Menunggu Verifikasi',
            self::STATUS_VERIFIED => 'Terverifikasi',
            self::STATUS_REJECTED => 'Ditolak',
            default => ucfirst($this->payment_status),
        };
    }

    // Accessor: menentukan warna badge Bootstrap sesuai status verifikasi DP
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->payment_status) {
            self::STATUS_UNPAID => 'bg-secondary',
            self::STATUS_WAITING_VERIFICATION => 'bg-warning text-dark',
            self::STATUS_VERIFIED => 'bg-success',
            self::STATUS_REJECTED => 'bg-danger',
            default => 'bg-light text-dark',
        };
    }

    // Accessor: menghasilkan URL aman ke route payments.proof (hanya pemilik/admin yang bisa buka)
    public function getProofUrlAttribute(): ?string
    {
        if (! $this->proof_image) {
            return null;
        }

        return route('payments.proof', $this);
    }

    // Mengecek apakah file bukti pembayaran berformat PDF (bukan gambar)
    public function isPdfProof(): bool
    {
        if (! $this->proof_image) {
            return false;
        }

        return strtolower(pathinfo($this->proof_image, PATHINFO_EXTENSION)) === 'pdf';
    }
}
