@extends('layouts.admin')

@section('title', 'Manajemen Reservasi & DP')
@section('page-title', 'Reservasi & Pembayaran DP')
@section('page-subtitle', 'Verifikasi bukti DP dan kelola status seluruh reservasi')

@section('content')
<div class="card-dr p-3 mb-3">
    <form method="GET" action="{{ route('admin.reservations.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Cari Kode / Nama Pelanggan</label>
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="DR-2026-... atau nama">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Tanggal</label>
            <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Status Reservasi</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(['pending' => 'Menunggu DP / Verifikasi', 'confirmed' => 'Dikonfirmasi', 'seated' => 'Sudah Datang', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', 'rejected' => 'Ditolak', 'expired' => 'Kedaluwarsa'] as $key => $label)
                    <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-dr-primary btn-sm flex-grow-1">Filter</button>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="card-dr overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Kode Booking</th>
                    <th>Pelanggan</th>
                    <th>Jadwal</th>
                    <th>Meja & Tamu</th>
                    <th>DP</th>
                    <th>Status DP</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $res)
                    <tr>
                        <td class="fw-bold">{{ $res->booking_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $res->user->name }}</div>
                            <div class="small text-muted">{{ $res->user->phone }}</div>
                        </td>
                        <td class="small">
                            <div class="fw-semibold">{{ $res->reservation_date->translatedFormat('d M Y') }}</div>
                            <div class="text-muted">{{ $res->time_range }}</div>
                        </td>
                        <td class="small">
                            Meja {{ $res->diningTable->table_number }} ({{ $res->diningTable->location }})<br>
                            <span class="text-muted">{{ $res->guest_count }} orang</span>
                        </td>
                        <td class="fw-semibold small">{{ $res->formatted_dp_amount }}</td>
                        <td>
                            @if($res->latestPayment)
                                <span class="badge {{ $res->latestPayment->status_badge_class }}">{{ $res->latestPayment->status_label }}</span>
                            @else
                                <span class="badge bg-secondary">Belum Upload</span>
                            @endif
                        </td>
                        <td><span class="badge {{ $res->status_badge_class }}">{{ $res->status_label }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.reservations.show', $res) }}" class="btn btn-sm btn-dr-primary">
                                <i class="fa-regular fa-eye me-1"></i> Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">Tidak ada reservasi yang sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-center">
        {{ $reservations->links() }}
    </div>
</div>
@endsection
