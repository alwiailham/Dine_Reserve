@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan')
@section('page-title', 'Data Pelanggan')
@section('page-subtitle', 'Daftar pelanggan terdaftar beserta jumlah reservasi')

@section('content')
<div class="card-dr p-3 mb-3">
    <form method="GET" action="{{ route('admin.customers.index') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama, email, atau nomor telepon..." style="max-width: 340px;">
        <button type="submit" class="btn btn-dr-primary btn-sm px-3">Cari</button>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
    </form>
</div>

<div class="card-dr overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Total Reservasi</th>
                    <th>Bergabung</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td class="fw-semibold">{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone ?: '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $customer->reservations_count }} reservasi</span></td>
                        <td class="small text-muted">{{ $customer->created_at->translatedFormat('d M Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-success">Riwayat</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-center">
        {{ $customers->links() }}
    </div>
</div>
@endsection
