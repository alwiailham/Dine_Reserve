@extends('layouts.customer')

@section('title', 'About Us')

@section('content')
<div class="container py-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=900&q=80"
                 alt="Tentang Restoran"
                 class="img-fluid rounded-4 shadow-sm w-100"
                 style="height: 380px; object-fit: cover;">
        </div>
        <div class="col-lg-6">
            <span class="badge bg-dr-soft text-dr-primary px-3 py-2 rounded-pill fw-semibold mb-3">Tentang Kami</span>
            <h1 class="fw-bold mb-3">{{ $setting->restaurant_name }}</h1>
            <p class="text-muted lh-lg mb-4">{{ $setting->description }}</p>

            <div class="row g-3 mb-4">
                <div class="col-6">
                    <div class="card-dr p-3">
                        <div class="fw-bold fs-4 text-dr-primary">{{ $activeTableCount }}</div>
                        <div class="small text-muted">Meja Siap Dipesan</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card-dr p-3">
                        <div class="fw-bold fs-4 text-dr-accent">{{ $totalMenuCount }}</div>
                        <div class="small text-muted">Pilihan Menu Tersedia</div>
                    </div>
                </div>
            </div>

            <div class="card-dr p-3 bg-light border-0">
                <div class="fw-semibold small mb-1"><i class="fa-solid fa-circle-info text-dr-primary me-1"></i> Kebijakan Reservasi & DP</div>
                <p class="small text-muted mb-0">
                    Nominal DP standar: <strong>{{ $setting->formatted_dp_amount }}</strong> per reservasi.
                    {{ $setting->cancellation_policy }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
