<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use InvalidArgumentException;

/**
 * Controller pengelolaan seluruh reservasi dan verifikasi bukti pembayaran DP oleh Admin.
 */
class ReservationController extends Controller
{
    public function __construct(
        private readonly ReservationService $reservationService
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $date = $request->query('date');
        $search = trim((string) $request->query('q', ''));

        $reservations = Reservation::query()
            ->with(['user', 'diningTable', 'latestPayment'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($date, fn ($q) => $q->whereDate('reservation_date', $date))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations', 'status', 'date', 'search'));
    }

    public function show(Reservation $reservation): View
    {
        $reservation->load([
            'user',
            'diningTable.features',
            'payments.verifier',
            'statusHistories.changedByUser',
        ]);

        return view('admin.reservations.show', compact('reservation'));
    }

    public function verifyPayment(Request $request, Reservation $reservation, Payment $payment): RedirectResponse
    {
        if ($payment->reservation_id !== $reservation->id) {
            abort(404);
        }

        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'verification_notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['action'] === 'reject' && empty(trim((string) ($validated['verification_notes'] ?? '')))) {
            return back()->withErrors(['verification_notes' => 'Alasan penolakan bukti DP wajib diisi.']);
        }

        try {
            $this->reservationService->verifyPayment(
                $payment,
                Auth::user(),
                $validated['action'] === 'approve',
                $validated['verification_notes'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        $message = $validated['action'] === 'approve'
            ? 'Bukti DP diverifikasi dan reservasi telah dikonfirmasi!'
            : 'Bukti DP ditolak. Pelanggan dapat mengunggah ulang bukti pembayaran yang valid.';

        return back()->with('success', $message);
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,seated,completed,cancelled,rejected,expired'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['status'] === Reservation::STATUS_REJECTED && empty(trim((string) ($validated['notes'] ?? '')))) {
            return back()->withErrors(['notes' => 'Alasan penolakan reservasi wajib diisi.']);
        }

        try {
            $this->reservationService->transitionStatus(
                $reservation,
                $validated['status'],
                Auth::user(),
                $validated['notes'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Status reservasi berhasil diperbarui.');
    }
}
