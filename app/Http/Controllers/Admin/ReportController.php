<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Controller laporan reservasi berdasarkan rentang tanggal, status,
 * meja yang paling sering digunakan, dan ringkasan DP terverifikasi.
 */
class ReportController extends Controller
{
    /**
     * Menghitung dan menampilkan laporan reservasi sesuai filter periode dan status.
     */
    public function index(Request $request): View
    {
        // Default rentang tanggal adalah awal hingga akhir bulan berjalan (Asia/Jakarta)
        $startDate = $request->query('start_date', Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::now('Asia/Jakarta')->endOfMonth()->toDateString());
        $status = $request->query('status');

        // Query dasar reservasi dalam rentang tanggal yang dipilih
        $baseQuery = Reservation::query()
            ->whereDate('reservation_date', '>=', $startDate)
            ->whereDate('reservation_date', '<=', $endDate);

        if ($status) {
            $baseQuery->where('status', $status);
        }

        // Ambil seluruh baris reservasi terfilter untuk tabel detail dan ringkasan
        $reservations = (clone $baseQuery)
            ->with(['user', 'diningTable', 'latestPayment'])
            ->orderByDesc('reservation_date')
            ->orderByDesc('start_time')
            ->get();

        // Hitung statistik ringkasan laporan: total reservasi, total tamu, distribusi status, & DP terverifikasi
        $summary = [
            'total' => $reservations->count(),
            'total_guests' => $reservations->sum('guest_count'),
            'by_status' => $reservations->groupBy('status')->map->count()->all(),
            'verified_dp' => (float) Payment::query()
                ->where('payment_status', Payment::STATUS_VERIFIED)
                ->whereHas('reservation', function ($q) use ($startDate, $endDate, $status) {
                    $q->whereDate('reservation_date', '>=', $startDate)
                        ->whereDate('reservation_date', '<=', $endDate)
                        ->when($status, fn ($s) => $s->where('status', $status));
                })
                ->sum('amount'),
            'total_customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
        ];

        // Daftar 5 meja yang paling sering dipesan pada rentang tanggal terpilih
        $popularTables = Reservation::query()
            ->select('dining_table_id', DB::raw('COUNT(*) as total_bookings'))
            ->with('diningTable')
            ->whereDate('reservation_date', '>=', $startDate)
            ->whereDate('reservation_date', '<=', $endDate)
            ->groupBy('dining_table_id')
            ->orderByDesc('total_bookings')
            ->take(5)
            ->get();

        return view('admin.reports.index', compact(
            'reservations',
            'summary',
            'popularTables',
            'startDate',
            'endDate',
            'status'
        ));
    }
}
