@extends('layouts.customer')

@section('title', 'Home')

@section('content')
{{-- Hero Section --}}
<section class="py-5 bg-white border-bottom">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-dr-soft text-dr-primary px-3 py-2 rounded-pill fw-semibold mb-3">
                    <i class="fa-regular fa-clock me-1"></i> Buka Setiap Hari {{ $setting->operating_hours }}
                </span>
                <h1 class="display-5 fw-bold lh-sm mb-3">
                    Reservasi Meja di <span class="text-dr-primary">{{ $setting->restaurant_name }}</span> Lebih Mudah & Nyaman
                </h1>
                <p class="lead text-muted mb-4" style="font-size: 1.05rem;">
                    {{ $setting->description }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('customer.reservations.create') }}" class="btn btn-dr-primary btn-lg px-4">
                        <i class="fa-regular fa-calendar-check me-2"></i> Reservasi Meja
                    </a>
                    <a href="{{ route('menus.index') }}" class="btn btn-dr-outline btn-lg px-4">
                        <i class="fa-solid fa-book-open me-2"></i> Lihat Menu
                    </a>
                </div>
                <div class="row g-3 mt-4 pt-2 border-top">
                    <div class="col-4">
                        <div class="fw-bold fs-4 text-dr-primary">{{ $activeTableCount }}+</div>
                        <div class="text-muted small">Meja Tersedia</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-4 text-dr-accent">{{ $setting->reservation_duration_minutes }}m</div>
                        <div class="text-muted small">Durasi Standar</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-4 text-dark">{{ $setting->formatted_dp_amount }}</div>
                        <div class="text-muted small">DP Reservasi</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=80"
                         alt="Suasana Restoran"
                         class="img-fluid rounded-4 shadow-sm w-100"
                         style="height: 410px; object-fit: cover;">
                    <div class="card-dr p-3 position-absolute bottom-0 start-0 m-3 d-none d-sm-flex align-items-center gap-3">
                        <div class="rounded-circle bg-warning-subtle text-warning p-3">
                            <i class="fa-solid fa-shield-heart fa-lg"></i>
                        </div>
                        <div>
                            <div class="fw-bold small">Konfirmasi Aman dengan DP</div>
                            <div class="text-muted" style="font-size: 0.78rem;">Bebas bentrok jadwal & double booking</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Menu Unggulan --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
            <div>
                <h2 class="fw-bold mb-1">Menu Unggulan</h2>
                <p class="text-muted mb-0">Katalog pilihan favorit pelanggan kami.</p>
            </div>
            <a href="{{ route('menus.index') }}" class="btn btn-dr-outline btn-sm px-3">
                Lihat Semua Menu <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($featuredMenus as $menu)
                <div class="col-sm-6 col-lg-3">
                    <div class="card-dr h-100 d-flex flex-column">
                        @if($menu->image_url)
                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="menu-card-img w-100">
                        @else
                            <div class="menu-card-img bg-light d-flex align-items-center justify-content-center text-muted">
                                <i class="fa-solid fa-utensils fa-2x"></i>
                            </div>
                        @endif
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="badge bg-light text-dark border align-self-start mb-2">{{ $menu->category->name }}</span>
                            <h6 class="fw-bold mb-1">{{ $menu->name }}</h6>
                            <p class="text-muted small flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($menu->description, 70) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dr-primary">{{ $menu->formatted_price }}</span>
                                <a href="{{ route('menus.show', $menu) }}" class="btn btn-sm btn-light border">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card-dr p-5 text-center text-muted">
                        Belum ada menu unggulan yang ditambahkan.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Keunggulan & Alur Reservasi --}}
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-1">Mengapa Reservasi di {{ $setting->restaurant_name }}?</h2>
            <p class="text-muted mb-0">Tiga langkah sederhana untuk mengamankan meja terbaik Anda.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-dr p-4 h-100 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-dr-soft text-dr-primary mb-3" style="width: 56px; height: 56px;">
                        <i class="fa-regular fa-calendar-check fa-xl"></i>
                    </div>
                    <h5 class="fw-bold">1. Pilih Jadwal & Meja</h5>
                    <p class="text-muted small mb-0">Sistem memeriksa ketersediaan meja secara real-time sesuai kapasitas dan waktu kunjungan Anda.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-dr p-4 h-100 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-dr-accent mb-3" style="width: 56px; height: 56px;">
                        <i class="fa-solid fa-money-bill-transfer fa-xl"></i>
                    </div>
                    <h5 class="fw-bold">2. Bayar & Upload Bukti DP</h5>
                    <p class="text-muted small mb-0">Transfer DP sebesar {{ $setting->formatted_dp_amount }} melalui {{ $setting->bank_name ?: 'Bank' }} atau QRIS, lalu unggah bukti bayar.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-dr p-4 h-100 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-dr-soft text-dr-primary mb-3" style="width: 56px; height: 56px;">
                        <i class="fa-solid fa-circle-check fa-xl"></i>
                    </div>
                    <h5 class="fw-bold">3. Verifikasi & Konfirmasi</h5>
                    <p class="text-muted small mb-0">Admin memverifikasi bukti DP Anda dan segera mengonfirmasi kode booking untuk hari kedatangan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Informasi Kontak Singkat --}}
<section class="py-5">
    <div class="container">
        <div class="card-dr p-4 p-md-5 bg-white">
            <div class="row align-items-center g-4">
                <div class="col-md-8">
                    <h3 class="fw-bold mb-2">Siap Berkunjung?</h3>
                    <p class="text-muted mb-1"><i class="fa-solid fa-location-dot text-dr-primary me-2"></i>{{ $setting->address }}</p>
                    <p class="text-muted mb-0"><i class="fa-regular fa-clock text-dr-accent me-2"></i>{{ $setting->operating_hours }} &nbsp;|&nbsp; <i class="fa-solid fa-phone text-dr-primary me-2"></i>{{ $setting->phone }}</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('customer.reservations.create') }}" class="btn btn-dr-primary btn-lg px-4">
                        Pesan Meja Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
