<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

/**
 * Controller Dashboard Admin: ringkasan statistik, grafik reservasi 7 hari terakhir
 * (Chart.js), dan daftar reservasi terbaru.
 */
class DashboardController extends Controller
{
    /**
     * Mengumpulkan seluruh data ringkasan dan statistik untuk ditampilkan pada Dashboard Admin.
     */
    public function index(): View
    {
        // Tanggal hari ini berdasarkan zona waktu restoran (Asia/Jakarta)
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        // Kumpulan angka ringkasan untuk kartu statistik di bagian atas dashboard
        $stats = [
            'total_reservations' => Reservation::count(),
            'today_reservations' => Reservation::whereDate('reservation_date', $today)->count(),
            'pending_reservations' => Reservation::where('status', Reservation::STATUS_PENDING)->count(),
            'confirmed_reservations' => Reservation::where('status', Reservation::STATUS_CONFIRMED)->count(),
            'waiting_dp_verification' => Payment::where('payment_status', Payment::STATUS_WAITING_VERIFICATION)->count(),
            'total_customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'active_tables' => DiningTable::availableForBooking()->count(),
            'verified_dp_total' => (float) Payment::where('payment_status', Payment::STATUS_VERIFIED)->sum('amount'),
        ];

        // Data grafik batang 7 hari terakhir: menyimpan label tanggal (sumbu X) & jumlah reservasi (sumbu Y)
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now('Asia/Jakarta')->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');
            $chartData[] = Reservation::whereDate('reservation_date', $date->toDateString())->count();
        }

        // Data grafik doughnut distribusi jumlah reservasi berdasarkan masing-masing status
        $statusCounts = [
            'pending' => Reservation::where('status', Reservation::STATUS_PENDING)->count(),
            'confirmed' => Reservation::where('status', Reservation::STATUS_CONFIRMED)->count(),
            'seated' => Reservation::where('status', Reservation::STATUS_SEATED)->count(),
            'completed' => Reservation::where('status', Reservation::STATUS_COMPLETED)->count(),
            'cancelled' => Reservation::where('status', Reservation::STATUS_CANCELLED)->count(),
            'rejected' => Reservation::where('status', Reservation::STATUS_REJECTED)->count(),
        ];

        // Mengambil 8 reservasi terbaru beserta relasi pelanggan, meja, dan pembayaran terakhir (hindari N+1 query)
        $recentReservations = Reservation::query()
            ->with(['user', 'diningTable', 'latestPayment'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'chartLabels',
            'chartData',
            'statusCounts',
            'recentReservations'
        ));
    }
}
