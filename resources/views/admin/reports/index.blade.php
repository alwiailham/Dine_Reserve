@extends('layouts.admin')

@section('title', 'Laporan Reservasi')
@section('page-title', 'Laporan Reservasi')
@section('page-subtitle', 'Ringkasan statistik berdasarkan rentang tanggal dan status')

@section('content')
{{-- Form filter periode tanggal, status, serta tombol cetak laporan (window.print) --}}
<div class="card-dr p-3 mb-4">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Filter Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(['pending', 'confirmed', 'seated', 'completed', 'cancelled', 'rejected', 'expired'] as $st)
                    <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-dr-primary btn-sm flex-grow-1">Tampilkan</button>
            <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-print"></i> Cetak</button>
        </div>
    </form>
</div>

{{-- Kartu ringkasan angka laporan pada rentang tanggal terpilih --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-dr p-3"><div class="small text-muted">Total Reservasi</div><div class="fs-3 fw-bold">{{ $summary['total'] }}</div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-dr p-3"><div class="small text-muted">Total Tamu</div><div class="fs-3 fw-bold">{{ $summary['total_guests'] }}</div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-dr p-3"><div class="small text-muted">DP Terverifikasi</div><div class="fs-4 fw-bold text-success">Rp {{ number_format($summary['verified_dp'], 0, ',', '.') }}</div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-dr p-3"><div class="small text-muted">Total Pelanggan</div><div class="fs-3 fw-bold">{{ $summary['total_customers'] }}</div></div>
    </div>
</div>

{{-- Daftar 5 meja terpopuler dan rekap jumlah reservasi per status --}}
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card-dr p-4 h-100">
            <h6 class="fw-bold mb-3">Meja Paling Sering Digunakan</h6>
            <ul class="list-group list-group-flush small">
                @forelse($popularTables as $pt)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>Meja <strong>{{ $pt->diningTable->table_number }}</strong> ({{ $pt->diningTable->location }})</span>
                        <span class="badge bg-success">{{ $pt->total_bookings }} kali</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Belum ada data pada periode ini.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card-dr p-4 h-100">
            <h6 class="fw-bold mb-3">Ringkasan per Status</h6>
            <div class="row g-2 small">
                @forelse($summary['by_status'] as $st => $count)
                    <div class="col-6 col-md-4">
                        <div class="border rounded p-2 d-flex justify-content-between">
                            <span>{{ ucfirst($st) }}</span>
                            <strong>{{ $count }}</strong>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-muted">Belum ada data pada periode ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Tabel detail seluruh reservasi yang masuk dalam filter laporan --}}
<div class="card-dr overflow-hidden">
    <div class="p-3 border-bottom fw-bold">Detail Data Reservasi</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Pelanggan</th>
                    <th>Meja</th>
                    <th>Tamu</th>
                    <th>DP</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $res)
                    <tr>
                        <td class="fw-bold">{{ $res->booking_code }}</td>
                        <td>{{ $res->reservation_date->translatedFormat('d M Y') }}</td>
                        <td>{{ $res->time_range }}</td>
                        <td>{{ $res->user->name }}</td>
                        <td>Meja {{ $res->diningTable->table_number }}</td>
                        <td>{{ $res->guest_count }}</td>
                        <td>{{ $res->formatted_dp_amount }}</td>
                        <td><span class="badge {{ $res->status_badge_class }}">{{ $res->status_label }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data reservasi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
