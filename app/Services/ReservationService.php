<?php

namespace App\Services;

use App\Models\DiningTable;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\ReservationStatusHistory;
use App\Models\RestaurantSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Service Class untuk seluruh logika bisnis reservasi meja dan pembayaran DP.
 * Memisahkan aturan bisnis kompleks dari Controller agar mudah dibaca dan diuji.
 */
class ReservationService
{
    /**
     * Menghitung jam selesai reservasi berdasarkan durasi standar di pengaturan restoran.
     */
    public function calculateEndTime(string $startTime, ?RestaurantSetting $setting = null): string
    {
        $setting ??= RestaurantSetting::current();
        $duration = max(30, (int) $setting->reservation_duration_minutes);

        return Carbon::createFromFormat('H:i', substr($startTime, 0, 5), 'Asia/Jakarta')
            ->addMinutes($duration)
            ->format('H:i:s');
    }

    /**
     * Memvalidasi bahwa tanggal & rentang jam reservasi tidak di masa lalu
     * dan berada dalam jam operasional restoran (zona waktu Asia/Jakarta).
     */
    public function validateSchedule(string $date, string $startTime, ?RestaurantSetting $setting = null): array
    {
        $setting ??= RestaurantSetting::current();
        $tz = 'Asia/Jakarta';

        $normalizedStart = substr($startTime, 0, 5);
        $startDateTime = Carbon::createFromFormat('Y-m-d H:i', "{$date} {$normalizedStart}", $tz);
        $now = Carbon::now($tz);

        if ($startDateTime->lt($now->copy()->subMinutes(1))) {
            throw new InvalidArgumentException('Tanggal dan jam reservasi tidak boleh berada di masa lalu.');
        }

        $endTime = $this->calculateEndTime($normalizedStart, $setting);
        $opening = substr($setting->opening_time, 0, 5) . ':00';
        $closing = substr($setting->closing_time, 0, 5) . ':00';
        $startFull = $normalizedStart . ':00';

        if ($startFull < $opening || $endTime > $closing) {
            $hours = substr($opening, 0, 5) . ' - ' . substr($closing, 0, 5) . ' WIB';
            throw new InvalidArgumentException("Jam reservasi (beserta durasi {$setting->reservation_duration_minutes} menit) harus berada di dalam jam operasional restoran ({$hours}).");
        }

        return [
            'reservation_date' => $date,
            'start_time' => $startFull,
            'end_time' => $endTime,
        ];
    }

    /**
     * Mengambil daftar meja yang tersedia untuk tanggal, waktu, dan jumlah tamu tertentu.
     * Meja harus berstatus 'available', kapasitas >= guestCount,
     * dan tidak memiliki reservasi aktif yang bertabrakan (overlap).
     *
     * Rumus benturan waktu (overlap):
     *   new_start < existing_end AND new_end > existing_start
     * Dengan rumus ini, reservasi berakhir 12:00 TIDAK bentrok dengan reservasi mulai 12:00.
     *
     * @return Collection<int, DiningTable>
     */
    public function getAvailableTables(string $date, string $startTime, string $endTime, int $guestCount): Collection
    {
        $startFull = strlen($startTime) === 5 ? $startTime . ':00' : $startTime;
        $endFull = strlen($endTime) === 5 ? $endTime . ':00' : $endTime;

        return DiningTable::query()
            ->with('features')
            ->availableForBooking()
            ->where('capacity', '>=', $guestCount)
            ->whereDoesntHave('reservations', function ($query) use ($date, $startFull, $endFull) {
                $query->whereDate('reservation_date', $date)
                    ->whereIn('status', Reservation::BLOCKING_STATUSES)
                    ->where('start_time', '<', $endFull)
                    ->where('end_time', '>', $startFull);
            })
            ->orderBy('capacity')
            ->orderBy('table_number')
            ->get();
    }

    /**
     * Memeriksa apakah satu meja spesifik memiliki benturan jadwal.
     */
    public function hasOverlap(int $diningTableId, string $date, string $startTime, string $endTime, ?int $excludeReservationId = null): bool
    {
        $startFull = strlen($startTime) === 5 ? $startTime . ':00' : $startTime;
        $endFull = strlen($endTime) === 5 ? $endTime . ':00' : $endTime;

        return Reservation::query()
            ->where('dining_table_id', $diningTableId)
            ->whereDate('reservation_date', $date)
            ->whereIn('status', Reservation::BLOCKING_STATUSES)
            ->when($excludeReservationId, fn ($q) => $q->where('id', '!=', $excludeReservationId))
            ->where('start_time', '<', $endFull)
            ->where('end_time', '>', $startFull)
            ->exists();
    }

    /**
     * Menghasilkan kode booking unik dengan format DR-YYYY-XXXXXX.
     */
    public function generateBookingCode(): string
    {
        $year = Carbon::now('Asia/Jakarta')->format('Y');

        do {
            $random = strtoupper(Str::random(6));
            $code = "DR-{$year}-{$random}";
        } while (Reservation::where('booking_code', $code)->exists());

        return $code;
    }

    /**
     * Membuat reservasi baru di dalam database transaction.
     * Pemeriksaan ulang status meja, kapasitas, dan benturan jadwal dilakukan
     * di dalam transaction dengan lockForUpdate() untuk mencegah double booking
     * ketika dua pelanggan memesan meja yang sama secara bersamaan.
     */
    public function createReservation(User $customer, array $data): Reservation
    {
        $setting = RestaurantSetting::current();
        $schedule = $this->validateSchedule(
            $data['reservation_date'],
            $data['start_time'],
            $setting
        );

        return DB::transaction(function () use ($customer, $data, $schedule, $setting) {
            // Lock baris meja agar transaksi konkuren mengantre secara aman
            $table = DiningTable::query()
                ->whereKey($data['dining_table_id'])
                ->lockForUpdate()
                ->first();

            if (! $table) {
                throw new InvalidArgumentException('Meja yang dipilih tidak ditemukan.');
            }

            if ($table->status !== DiningTable::STATUS_AVAILABLE) {
                throw new InvalidArgumentException("Meja {$table->table_number} sedang tidak tersedia ({$table->status_label}).");
            }

            $guestCount = (int) $data['guest_count'];
            if ($guestCount > $table->capacity) {
                throw new InvalidArgumentException("Jumlah tamu ({$guestCount}) melebihi kapasitas Meja {$table->table_number} ({$table->capacity} orang).");
            }

            // Pemeriksaan ulang benturan jadwal di dalam transaction
            if ($this->hasOverlap($table->id, $schedule['reservation_date'], $schedule['start_time'], $schedule['end_time'])) {
                throw new InvalidArgumentException("Meja {$table->table_number} sudah dipesan pada rentang waktu tersebut. Silakan pilih meja atau jadwal lain.");
            }

            $reservation = Reservation::create([
                'user_id' => $customer->id,
                'dining_table_id' => $table->id,
                'booking_code' => $this->generateBookingCode(),
                'reservation_date' => $schedule['reservation_date'],
                'start_time' => $schedule['start_time'],
                'end_time' => $schedule['end_time'],
                'guest_count' => $guestCount,
                'dp_amount' => $setting->dp_amount,
                'status' => Reservation::STATUS_PENDING,
                'customer_notes' => $data['customer_notes'] ?? null,
            ]);

            $this->recordStatusHistory(
                $reservation,
                null,
                Reservation::STATUS_PENDING,
                $customer,
                'Reservasi dibuat. Menunggu pembayaran DP dan verifikasi admin.'
            );

            return $reservation;
        });
    }

    /**
     * Mencatat upload bukti pembayaran DP dari pelanggan.
     * Menjaga riwayat jika pelanggan mengunggah ulang setelah penolakan sebelumnya.
     */
    public function submitDpPayment(Reservation $reservation, User $customer, array $data, UploadedFile $proofFile): Payment
    {
        if ($reservation->user_id !== $customer->id) {
            throw new InvalidArgumentException('Anda tidak memiliki izin mengunggah bukti DP untuk reservasi ini.');
        }

        if ($reservation->status !== Reservation::STATUS_PENDING) {
            throw new InvalidArgumentException('Pembayaran DP hanya dapat diunggah untuk reservasi yang berstatus menunggu.');
        }

        if ($reservation->hasVerifiedPayment()) {
            throw new InvalidArgumentException('Pembayaran DP untuk reservasi ini sudah terverifikasi.');
        }

        return DB::transaction(function () use ($reservation, $customer, $data, $proofFile) {
            // Simpan file dengan nama acak aman di storage/app/public/payment_proofs
            $storedPath = $proofFile->store('payment_proofs', 'public');

            $payment = Payment::create([
                'reservation_id' => $reservation->id,
                'amount' => $reservation->dp_amount,
                'payment_method' => $data['payment_method'],
                'sender_name' => $data['sender_name'],
                'proof_image' => $storedPath,
                'payment_status' => Payment::STATUS_WAITING_VERIFICATION,
                'paid_at' => Carbon::now('Asia/Jakarta'),
            ]);

            $this->recordStatusHistory(
                $reservation,
                $reservation->status,
                $reservation->status,
                $customer,
                "Bukti pembayaran DP diunggah ({$payment->method_label}, {$payment->formatted_amount}). Menunggu verifikasi admin."
            );

            return $payment;
        });
    }

    /**
     * Admin memverifikasi bukti pembayaran DP (terima atau tolak).
     * Jika diverifikasi, status reservasi otomatis berubah ke 'confirmed'.
     * Jika ditolak, status pembayaran menjadi 'rejected' (pelanggan dapat upload ulang
     * atau admin menolak reservasi secara terpisah).
     */
    public function verifyPayment(Payment $payment, User $admin, bool $approve, ?string $notes = null): Payment
    {
        return DB::transaction(function () use ($payment, $admin, $approve, $notes) {
            $reservation = $payment->reservation()->lockForUpdate()->firstOrFail();

            if ($payment->payment_status !== Payment::STATUS_WAITING_VERIFICATION) {
                throw new InvalidArgumentException('Pembayaran ini sudah diproses sebelumnya.');
            }

            if ($approve) {
                $payment->update([
                    'payment_status' => Payment::STATUS_VERIFIED,
                    'verified_by' => $admin->id,
                    'verified_at' => Carbon::now('Asia/Jakarta'),
                    'verification_notes' => $notes ?: 'Bukti pembayaran DP valid dan telah diverifikasi.',
                ]);

                if ($reservation->status === Reservation::STATUS_PENDING) {
                    $this->transitionStatus(
                        $reservation,
                        Reservation::STATUS_CONFIRMED,
                        $admin,
                        $notes ?: 'DP diverifikasi dan reservasi dikonfirmasi oleh admin.'
                    );
                }
            } else {
                $payment->update([
                    'payment_status' => Payment::STATUS_REJECTED,
                    'verified_by' => $admin->id,
                    'verified_at' => Carbon::now('Asia/Jakarta'),
                    'verification_notes' => $notes ?: 'Bukti pembayaran DP tidak valid.',
                ]);

                $this->recordStatusHistory(
                    $reservation,
                    $reservation->status,
                    $reservation->status,
                    $admin,
                    'Bukti DP ditolak: ' . ($notes ?: 'Silakan unggah ulang bukti pembayaran yang valid.')
                );
            }

            return $payment->fresh(['verifier', 'reservation']);
        });
    }

    /**
     * Mengubah status reservasi dengan validasi peta transisi ALLOWED_TRANSITIONS.
     * Reservasi tidak boleh dikonfirmasi sebelum DP terverifikasi (jika dp_amount > 0).
     */
    public function transitionStatus(Reservation $reservation, string $newStatus, ?User $actor = null, ?string $notes = null): Reservation
    {
        $oldStatus = $reservation->status;

        if ($oldStatus === $newStatus) {
            return $reservation;
        }

        if (! $reservation->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException("Transisi status dari '{$oldStatus}' ke '{$newStatus}' tidak diizinkan.");
        }

        if (
            $newStatus === Reservation::STATUS_CONFIRMED
            && (float) $reservation->dp_amount > 0
            && ! $reservation->hasVerifiedPayment()
        ) {
            throw new InvalidArgumentException('Reservasi tidak dapat dikonfirmasi sebelum pembayaran DP diverifikasi oleh admin.');
        }

        return DB::transaction(function () use ($reservation, $oldStatus, $newStatus, $actor, $notes) {
            $updateData = ['status' => $newStatus];

            if ($actor?->isAdmin() && $notes) {
                $updateData['admin_notes'] = $notes;
            }

            $reservation->update($updateData);

            $this->recordStatusHistory($reservation, $oldStatus, $newStatus, $actor, $notes);

            return $reservation->fresh();
        });
    }

    /**
     * Pembatalan reservasi oleh pelanggan dengan pengecekan kepemilikan
     * dan batas minimal jam sebelum jadwal reservasi.
     */
    public function cancelByCustomer(Reservation $reservation, User $customer, ?string $reason = null): Reservation
    {
        if ($reservation->user_id !== $customer->id) {
            throw new InvalidArgumentException('Anda tidak berhak membatalkan reservasi milik pelanggan lain.');
        }

        if (! in_array($reservation->status, [Reservation::STATUS_PENDING, Reservation::STATUS_CONFIRMED], true)) {
            throw new InvalidArgumentException('Reservasi dengan status saat ini tidak dapat dibatalkan.');
        }

        $setting = RestaurantSetting::current();
        $minHours = max(0, (int) $setting->cancellation_hours_before);

        $reservationStart = Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $reservation->reservation_date->format('Y-m-d') . ' ' . $reservation->start_time,
            'Asia/Jakarta'
        );

        if ($minHours > 0 && Carbon::now('Asia/Jakarta')->diffInMinutes($reservationStart, false) < ($minHours * 60)) {
            throw new InvalidArgumentException("Pembatalan hanya dapat dilakukan minimal {$minHours} jam sebelum jadwal reservasi.");
        }

        $note = $reason ? "Dibatalkan oleh pelanggan: {$reason}" : 'Dibatalkan oleh pelanggan.';

        return $this->transitionStatus($reservation, Reservation::STATUS_CANCELLED, $customer, $note);
    }

    /**
     * Mencatat perubahan status ke tabel reservation_status_histories.
     */
    public function recordStatusHistory(
        Reservation $reservation,
        ?string $oldStatus,
        string $newStatus,
        ?User $actor = null,
        ?string $notes = null
    ): ReservationStatusHistory {
        return ReservationStatusHistory::create([
            'reservation_id' => $reservation->id,
            'changed_by' => $actor?->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes' => $notes,
        ]);
    }
}
