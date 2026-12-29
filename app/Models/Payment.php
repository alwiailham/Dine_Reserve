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
    public const METHOD_BANK_TRANSFER = 'bank_transfer';
    public const METHOD_QRIS = 'qris';
    public const METHOD_E_WALLET = 'e_wallet';

    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_WAITING_VERIFICATION = 'waiting_verification';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';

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

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->amount, 0, ',', '.');
    }

    public function getMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            self::METHOD_BANK_TRANSFER => 'Transfer Bank',
            self::METHOD_QRIS => 'QRIS',
            self::METHOD_E_WALLET => 'E-Wallet',
            default => ucfirst(str_replace('_', ' ', $this->payment_method)),
        };
    }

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

    public function getProofUrlAttribute(): ?string
    {
        if (! $this->proof_image) {
            return null;
        }

        return route('payments.proof', $this);
    }

    public function isPdfProof(): bool
    {
        if (! $this->proof_image) {
            return false;
        }

        return strtolower(pathinfo($this->proof_image, PATHINFO_EXTENSION)) === 'pdf';
    }
}
