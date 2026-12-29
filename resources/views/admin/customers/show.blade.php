@extends('layouts.admin')

@section('title', 'Detail Pelanggan')
@section('page-title', 'Detail Pelanggan')
@section('page-subtitle', $customer->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
</div>

<div class="card-dr p-4 mb-4">
    <div class="row g-3 small">
        <div class="col-md-4"><div class="text-muted">Nama Lengkap</div><div class="fw-bold fs-6">{{ $customer->name }}</div></div>
        <div class="col-md-4"><div class="text-muted">Email</div><div class="fw-semibold">{{ $customer->email }}</div></div>
        <div class="col-md-4"><div class="text-muted">Telepon</div><div class="fw-semibold">{{ $customer->phone ?: '-' }}</div></div>
    </div>
</div>

<div class="card-dr overflow-hidden">
    <div class="p-3 border-bottom fw-bold">Riwayat Reservasi Pelanggan</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Kode Booking</th>
                    <th>Jadwal</th>
                    <th>Meja</th>
                    <th>DP</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $res)
                    <tr>
                        <td class="fw-bold">{{ $res->booking_code }}</td>
                        <td class="small">{{ $res->reservation_date->translatedFormat('d M Y') }} ({{ $res->time_range }})</td>
                        <td>Meja {{ $res->diningTable->table_number }}</td>
                        <td>{{ $res->formatted_dp_amount }}</td>
                        <td><span class="badge {{ $res->status_badge_class }}">{{ $res->status_label }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.reservations.show', $res) }}" class="btn btn-sm btn-light border">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Pelanggan ini belum memiliki reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-center">{{ $reservations->links() }}</div>
</div>
@endsection
