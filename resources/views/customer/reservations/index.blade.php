@extends('layouts.customer')

@section('title', 'Reservasi Saya')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="fw-bold mb-1">Reservasi Saya</h1>
            <p class="text-muted mb-0">Pantau status pembayaran DP dan konfirmasi reservasi meja Anda.</p>
        </div>
        <a href="{{ route('customer.reservations.create') }}" class="btn btn-dr-primary">
            <i class="fa-regular fa-calendar-plus me-1"></i> Buat Reservasi Baru
        </a>
    </div>

    <div class="card-dr overflow-hidden">
        @if($reservations->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="fa-regular fa-calendar fa-3x mb-3"></i>
                <h5 class="fw-bold text-dark">Belum Ada Reservasi</h5>
                <p class="small mb-3">Anda belum memiliki riwayat reservasi meja.</p>
                <a href="{{ route('customer.reservations.create') }}" class="btn btn-dr-primary btn-sm px-4">Pesan Meja Sekarang</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Kode Booking</th>
                            <th>Jadwal</th>
                            <th>Meja & Tamu</th>
                            <th>Nominal DP</th>
                            <th>Status DP</th>
                            <th>Status Reservasi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservations as $reservation)
                            <tr>
                                <td class="fw-bold text-dr-primary">{{ $reservation->booking_code }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $reservation->reservation_date->translatedFormat('d M Y') }}</div>
                                    <div class="small text-muted">{{ $reservation->time_range }}</div>
                                </td>
                                <td>
                                    <div>Meja {{ $reservation->diningTable->table_number }} ({{ $reservation->diningTable->location }})</div>
                                    <div class="small text-muted">{{ $reservation->guest_count }} tamu</div>
                                </td>
                                <td class="fw-semibold">{{ $reservation->formatted_dp_amount }}</td>
                                <td>
                                    @if($reservation->latestPayment)
                                        <span class="badge {{ $reservation->latestPayment->status_badge_class }}">
                                            {{ $reservation->latestPayment->status_label }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">Belum Upload DP</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $reservation->status_badge_class }}">
                                        {{ $reservation->status_label }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('customer.reservations.show', $reservation) }}" class="btn btn-sm btn-dr-outline">
                                        Detail
                                        @if($reservation->status === 'pending' && (!$reservation->latestPayment || $reservation->latestPayment->payment_status === 'rejected'))
                                            / Bayar DP
                                        @endif
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $reservations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
