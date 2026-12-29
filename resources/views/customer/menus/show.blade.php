@extends('layouts.customer')

@section('title', $menu->name)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('menus.index') }}" class="text-decoration-none">Menu</a></li>
            <li class="breadcrumb-item active">{{ $menu->name }}</li>
        </ol>
    </nav>

    <div class="card-dr p-4 p-lg-5">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                @if($menu->image_url)
                    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="img-fluid rounded-4 w-100" style="max-height: 400px; object-fit: cover;">
                @else
                    <div class="bg-light rounded-4 d-flex align-items-center justify-content-center text-muted" style="height: 360px;">
                        <i class="fa-solid fa-utensils fa-4x"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-2 mb-3">
                    <span class="badge bg-light text-dark border px-3 py-2">{{ $menu->category->name }}</span>
                    @if($menu->isAvailable())
                        <span class="badge bg-success px-3 py-2">Tersedia</span>
                    @else
                        <span class="badge bg-danger px-3 py-2">Tidak Tersedia</span>
                    @endif
                </div>
                <h1 class="fw-bold mb-2">{{ $menu->name }}</h1>
                <h3 class="fw-bold text-dr-primary mb-4">{{ $menu->formatted_price }}</h3>
                <p class="text-muted lh-lg mb-4">{{ $menu->description ?: 'Tidak ada deskripsi tambahan untuk menu ini.' }}</p>

                <div class="alert alert-light border small mb-4">
                    <i class="fa-solid fa-circle-info text-dr-primary me-1"></i>
                    Menu ditampilkan sebagai katalog informasi. Pemesanan makanan dilakukan langsung di restoran saat kunjungan.
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('customer.reservations.create') }}" class="btn btn-dr-primary px-4">
                        <i class="fa-regular fa-calendar-plus me-1"></i> Reservasi Meja
                    </a>
                    <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary px-4">Kembali ke Katalog</a>
                </div>
            </div>
        </div>
    </div>

    @if($relatedMenus->isNotEmpty())
        <div class="mt-5">
            <h4 class="fw-bold mb-3">Menu Lain di Kategori {{ $menu->category->name }}</h4>
            <div class="row g-4">
                @foreach($relatedMenus as $item)
                    <div class="col-md-4">
                        <div class="card-dr h-100">
                            @if($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="menu-card-img w-100">
                            @endif
                            <div class="p-3">
                                <h6 class="fw-bold mb-1">{{ $item->name }}</h6>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="fw-bold text-dr-primary">{{ $item->formatted_price }}</span>
                                    <a href="{{ route('menus.show', $item) }}" class="btn btn-sm btn-light border">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
