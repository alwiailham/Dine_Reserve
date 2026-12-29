<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\RestaurantSetting;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use InvalidArgumentException;

/**
 * Controller area reservasi pelanggan:
 * - Daftar reservasi milik sendiri
 * - Cek ketersediaan meja & buat reservasi
 * - Detail reservasi & upload bukti pembayaran DP
 * - Pembatalan reservasi sesuai kebijakan restoran
 */
class ReservationController extends Controller
{
    // Inject ReservationService agar logika bisnis kompleks terpisah dari controller
    public function __construct(
        private readonly ReservationService $reservationService
    ) {}

    /**
     * Menampilkan riwayat reservasi milik pelanggan yang sedang login.
     */
    public function index(): View
    {
        $reservations = Reservation::query()
            ->with(['diningTable', 'latestPayment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.reservations.index', compact('reservations'));
    }

    /**
     * Menampilkan halaman cek ketersediaan meja dan formulir pembuatan reservasi.
     */
    public function create(Request $request): View
    {
        $setting = RestaurantSetting::current();
        $defaultDate = Carbon::now('Asia/Jakarta')->addDay()->toDateString();

        // Nilai awal filter pencarian meja (default: besok, jam buka, 2 tamu)
        $searchDate = $request->query('reservation_date', $defaultDate);
        $searchTime = $request->query('start_time', substr($setting->opening_time, 0, 5));
        $searchGuests = max(1, (int) $request->query('guest_count', 2));

        $availableTables = null;
        $endTime = null;
        $scheduleError = null;

        // Jika pengguna sudah menekan tombol "Cari Meja Tersedia", validasi jadwal lalu cari meja kosong
        if ($request->filled(['reservation_date', 'start_time', 'guest_count'])) {
            try {
                $schedule = $this->reservationService->validateSchedule($searchDate, $searchTime, $setting);
                $endTime = $schedule['end_time'];
                $availableTables = $this->reservationService->getAvailableTables(
                    $schedule['reservation_date'],
                    $schedule['start_time'],
                    $schedule['end_time'],
                    $searchGuests
                );
            } catch (InvalidArgumentException $e) {
                $scheduleError = $e->getMessage();
            }
        }

        // Bangun daftar pilihan jam mulai berdasarkan jam operasional & durasi standar
        $timeSlots = $this->buildTimeSlots($setting);

        return view('customer.reservations.create', compact(
            'setting',
            'searchDate',
            'searchTime',
            'searchGuests',
            'availableTables',
            'endTime',
            'scheduleError',
            'timeSlots'
        ));
    }

    /**
     * Menyimpan reservasi baru melalui ReservationService (atomic transaction + anti double booking).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reservation_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:30'],
            'dining_table_id' => ['required', 'exists:dining_tables,id'],
            'customer_notes' => ['nullable', 'string', 'max:500'],
        ], [
            'reservation_date.required' => 'Tanggal reservasi wajib dipilih.',
            'start_time.required' => 'Jam mulai reservasi wajib dipilih.',
            'guest_count.required' => 'Jumlah tamu wajib diisi.',
            'guest_count.min' => 'Minimal jumlah tamu adalah 1 orang.',
            'dining_table_id.required' => 'Silakan pilih salah satu meja yang tersedia.',
        ]);

        try {
            $reservation = $this->reservationService->createReservation(Auth::user(), $validated);
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['reservation' => $e->getMessage()]);
        }

        // Arahkan pelanggan ke halaman detail reservasi untuk melakukan pembayaran DP
        return redirect()
            ->route('customer.reservations.show', $reservation)
            ->with('success', "Reservasi {$reservation->booking_code} berhasil dibuat! Silakan lakukan pembayaran DP dan unggah bukti transfer agar admin dapat mengonfirmasi reservasi Anda.");
    }

    /**
     * Menampilkan detail satu reservasi milik pelanggan beserta info DP dan riwayat status.
     */
    public function show(Reservation $reservation): View
    {
        // Pastikan pelanggan hanya dapat melihat reservasinya sendiri
        $this->authorizeOwner($reservation);

        $reservation->load([
            'diningTable.features',
            'payments.verifier',
            'statusHistories.changedByUser',
        ]);

        $setting = RestaurantSetting::current();

        return view('customer.reservations.show', compact('reservation', 'setting'));
    }

    /**
     * Menerima dan menyimpan upload bukti pembayaran DP dari pelanggan.
     */
    public function uploadPayment(Request $request, Reservation $reservation): RedirectResponse
    {
        // Cegah pelanggan mengunggah bukti DP untuk reservasi milik orang lain
        $this->authorizeOwner($reservation);

        // Validasi metode pembayaran, nama pengirim, format file, dan ukuran maksimal 2 MB
        $validated = $request->validate([
            'payment_method' => ['required', 'in:' . implode(',', [
                Payment::METHOD_BANK_TRANSFER,
                Payment::METHOD_QRIS,
                Payment::METHOD_E_WALLET,
            ])],
            'sender_name' => ['required', 'string', 'max:150'],
            'proof_image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ], [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'sender_name.required' => 'Nama pengirim / pemilik rekening wajib diisi.',
            'proof_image.required' => 'Bukti pembayaran DP wajib diunggah.',
            'proof_image.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, WEBP, atau PDF.',
            'proof_image.max' => 'Ukuran file bukti pembayaran maksimal 2 MB.',
        ]);

        try {
            $this->reservationService->submitDpPayment(
                $reservation,
                Auth::user(),
                $validated,
                $request->file('proof_image')
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['payment' => $e->getMessage()]);
        }

        return redirect()
            ->route('customer.reservations.show', $reservation)
            ->with('success', 'Bukti pembayaran DP berhasil diunggah. Admin akan segera memverifikasi dan mengonfirmasi reservasi Anda.');
    }

    /**
     * Membatalkan reservasi milik pelanggan jika masih memenuhi batas waktu pembatalan.
     */
    public function cancel(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->authorizeOwner($reservation);

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:300'],
        ]);

        try {
            $this->reservationService->cancelByCustomer(
                $reservation,
                Auth::user(),
                $validated['reason'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cancel' => $e->getMessage()]);
        }

        return redirect()
            ->route('customer.reservations.show', $reservation)
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }

    /**
     * Memeriksa kepemilikan reservasi agar pelanggan tidak bisa mengakses data milik orang lain.
     */
    private function authorizeOwner(Reservation $reservation): void
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki izin mengakses data reservasi ini.');
        }
    }

    /**
     * Menghasilkan opsi jam mulai per 30 menit yang masih memungkinkan
     * selesai sebelum jam tutup restoran.
     *
     * @return array<int, string>
     */
    private function buildTimeSlots(RestaurantSetting $setting): array
    {
        $tz = 'Asia/Jakarta';
        $open = Carbon::createFromFormat('H:i', substr($setting->opening_time, 0, 5), $tz);
        $close = Carbon::createFromFormat('H:i', substr($setting->closing_time, 0, 5), $tz);
        $duration = max(30, (int) $setting->reservation_duration_minutes);
        $lastStart = $close->copy()->subMinutes($duration);

        $slots = [];
        $cursor = $open->copy();

        while ($cursor->lte($lastStart)) {
            $slots[] = $cursor->format('H:i');
            $cursor->addMinutes(30);
        }

        return $slots;
    }
}
