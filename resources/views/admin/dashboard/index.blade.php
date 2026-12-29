@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Ringkasan aktivitas reservasi dan verifikasi DP restoran')

@section('content')
{{-- Baris 1 kartu ringkasan statistik utama reservasi & verifikasi DP --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-dr p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Total Reservasi</div>
                    <div class="fs-3 fw-bold">{{ $stats['total_reservations'] }}</div>
                </div>
                <div class="rounded-3 bg-success-subtle text-success p-3"><i class="fa-regular fa-calendar-check fa-lg"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-dr p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Reservasi Hari Ini</div>
                    <div class="fs-3 fw-bold">{{ $stats['today_reservations'] }}</div>
                </div>
                <div class="rounded-3 bg-primary-subtle text-primary p-3"><i class="fa-solid fa-calendar-day fa-lg"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-dr p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Menunggu Verifikasi DP</div>
                    <div class="fs-3 fw-bold text-warning">{{ $stats['waiting_dp_verification'] }}</div>
                </div>
                <div class="rounded-3 bg-warning-subtle text-warning p-3"><i class="fa-solid fa-money-check-dollar fa-lg"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-dr p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Dikonfirmasi</div>
                    <div class="fs-3 fw-bold text-success">{{ $stats['confirmed_reservations'] }}</div>
                </div>
                <div class="rounded-3 bg-success-subtle text-success p-3"><i class="fa-solid fa-circle-check fa-lg"></i></div>
            </div>
        </div>
    </div>
</div>

{{-- Baris 2 kartu ringkasan pelanggan, meja aktif, dan akumulasi DP terverifikasi --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-dr p-3">
            <div class="text-muted small">Total Pelanggan</div>
            <div class="fs-4 fw-bold">{{ $stats['total_customers'] }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-dr p-3">
            <div class="text-muted small">Meja Aktif</div>
            <div class="fs-4 fw-bold">{{ $stats['active_tables'] }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-dr p-3">
            <div class="text-muted small">Total DP Terverifikasi</div>
            <div class="fs-4 fw-bold text-success">Rp {{ number_format($stats['verified_dp_total'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>

{{-- Area grafik Chart.js: tren 7 hari terakhir (batang) & distribusi status (doughnut) --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card-dr p-4 h-100">
            <h6 class="fw-bold mb-3">Grafik Reservasi 7 Hari Terakhir</h6>
            <canvas id="reservationTrendChart" height="115"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-dr p-4 h-100">
            <h6 class="fw-bold mb-3">Distribusi Status Reservasi</h6>
            <canvas id="statusPieChart" height="220"></canvas>
        </div>
    </div>
</div>

{{-- Tabel ringkas 8 reservasi terbaru beserta status DP & reservasi --}}
<div class="card-dr overflow-hidden">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Reservasi Terbaru</h6>
        <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Kode Booking</th>
                    <th>Pelanggan</th>
                    <th>Jadwal</th>
                    <th>Meja</th>
                    <th>Status DP</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReservations as $res)
                    <tr>
                        <td class="fw-bold">{{ $res->booking_code }}</td>
                        <td>{{ $res->user->name }}</td>
                        <td class="small">
                            {{ $res->reservation_date->translatedFormat('d M Y') }}<br>
                            <span class="text-muted">{{ $res->time_range }}</span>
                        </td>
                        <td>Meja {{ $res->diningTable->table_number }} ({{ $res->guest_count }} org)</td>
                        <td>
                            @if($res->latestPayment)
                                <span class="badge {{ $res->latestPayment->status_badge_class }}">{{ $res->latestPayment->status_label }}</span>
                            @else
                                <span class="badge bg-secondary">Belum Upload</span>
                            @endif
                        </td>
                        <td><span class="badge {{ $res->status_badge_class }}">{{ $res->status_label }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.reservations.show', $res) }}" class="btn btn-sm btn-light border">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Inisialisasi grafik batang (Chart.js) untuk jumlah reservasi 7 hari terakhir
const trendCtx = document.getElementById('reservationTrendChart');
new Chart(trendCtx, {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Jumlah Reservasi',
            data: @json($chartData),
            backgroundColor: '#2E7D32',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// Inisialisasi grafik doughnut (Chart.js) untuk proporsi status seluruh reservasi
const pieCtx = document.getElementById('statusPieChart');
new Chart(pieCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Dikonfirmasi', 'Sudah Datang', 'Selesai', 'Dibatalkan', 'Ditolak'],
        datasets: [{
            data: [
                {{ $statusCounts['pending'] }},
                {{ $statusCounts['confirmed'] }},
                {{ $statusCounts['seated'] }},
                {{ $statusCounts['completed'] }},
                {{ $statusCounts['cancelled'] }},
                {{ $statusCounts['rejected'] }}
            ],
            backgroundColor: ['#F59E0B', '#2E7D32', '#2563EB', '#64748B', '#1E293B', '#DC2626'],
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
@endpush
