@extends('layouts.customer')

@section('title', 'Contact')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <span class="badge bg-dr-soft text-dr-primary px-3 py-2 rounded-pill fw-semibold mb-2">Hubungi Kami</span>
        <h1 class="fw-bold">Informasi Kontak & Lokasi</h1>
        <p class="text-muted">Data berikut dikelola melalui Pengaturan Restoran pada Panel Admin.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-5">
            <div class="card-dr p-4 h-100">
                <h5 class="fw-bold mb-4">{{ $setting->restaurant_name }}</h5>
                <div class="d-flex gap-3 mb-3">
                    <i class="fa-solid fa-location-dot text-dr-primary mt-1 fa-fw"></i>
                    <div>
                        <div class="fw-semibold small">Alamat</div>
                        <div class="text-muted small">{{ $setting->address ?: 'Belum diatur oleh admin.' }}</div>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <i class="fa-solid fa-phone text-dr-primary mt-1 fa-fw"></i>
                    <div>
                        <div class="fw-semibold small">Telepon</div>
                        <div class="text-muted small">{{ $setting->phone ?: 'Belum diatur oleh admin.' }}</div>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <i class="fa-regular fa-envelope text-dr-primary mt-1 fa-fw"></i>
                    <div>
                        <div class="fw-semibold small">Email</div>
                        <div class="text-muted small">{{ $setting->email ?: 'Belum diatur oleh admin.' }}</div>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-4">
                    <i class="fa-regular fa-clock text-dr-accent mt-1 fa-fw"></i>
                    <div>
                        <div class="fw-semibold small">Jam Operasional</div>
                        <div class="text-muted small">{{ $setting->operating_hours }}</div>
                    </div>
                </div>

                @if($setting->maps_url)
                    <a href="{{ $setting->maps_url }}" target="_blank" rel="noopener" class="btn btn-dr-outline w-100">
                        <i class="fa-solid fa-map-location-dot me-1"></i> Buka di Google Maps
                    </a>
                @endif
            </div>
        </div>

        <div class="col-md-5">
            <div class="card-dr p-4 h-100">
                <h5 class="fw-bold mb-3">Informasi Pembayaran DP</h5>
                <p class="text-muted small">Untuk konfirmasi reservasi, pelanggan diminta mentransfer DP sebesar <strong>{{ $setting->formatted_dp_amount }}</strong> ke rekening resmi berikut:</p>
                <div class="bg-light rounded-3 p-3 mb-3">
                    <div class="small text-muted">Bank</div>
                    <div class="fw-bold">{{ $setting->bank_name ?: '-' }}</div>
                    <div class="small text-muted mt-2">Nomor Rekening</div>
                    <div class="fw-bold fs-5 text-dr-primary">{{ $setting->bank_account_number ?: '-' }}</div>
                    <div class="small text-muted mt-2">Atas Nama</div>
                    <div class="fw-semibold">{{ $setting->bank_account_holder ?: '-' }}</div>
                </div>
                <a href="{{ route('customer.reservations.create') }}" class="btn btn-dr-primary w-100">
                    <i class="fa-regular fa-calendar-plus me-1"></i> Buat Reservasi Sekarang
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
