@extends('layouts.customer')

@section('title', 'Katalog Menu')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
        <div>
            <h1 class="fw-bold mb-1">Katalog Menu</h1>
            <p class="text-muted mb-0">Daftar makanan dan minuman sebagai referensi sebelum kunjungan Anda.</p>
        </div>
        <form method="GET" action="{{ route('menus.index') }}" class="d-flex gap-2">
            @if($selectedCategory)
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari menu...">
            <button type="submit" class="btn btn-dr-primary px-3"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>

    {{-- Filter Kategori --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('menus.index', ['q' => $search ?: null]) }}"
           class="btn btn-sm rounded-pill px-3 {{ !$selectedCategory ? 'btn-dr-primary' : 'btn-outline-secondary' }}">
            Semua Kategori
        </a>
        @foreach($categories as $category)
            <a href="{{ route('menus.index', ['category' => $category->id, 'q' => $search ?: null]) }}"
               class="btn btn-sm rounded-pill px-3 {{ $selectedCategory === $category->id ? 'btn-dr-primary' : 'btn-outline-secondary' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    {{-- Daftar Menu --}}
    <div class="row g-4">
        @forelse($menus as $menu)
            <div class="col-sm-6 col-lg-4">
                <div class="card-dr h-100 d-flex flex-column {{ !$menu->isAvailable() ? 'opacity-75' : '' }}">
                    <div class="position-relative">
                        @if($menu->image_url)
                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="menu-card-img w-100">
                        @else
                            <div class="menu-card-img bg-light d-flex align-items-center justify-content-center text-muted">
                                <i class="fa-solid fa-utensils fa-2x"></i>
                            </div>
                        @endif
                        @if(!$menu->isAvailable())
                            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Tidak Tersedia</span>
                        @elseif($menu->is_featured)
                            <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2"><i class="fa-solid fa-star me-1"></i>Unggulan</span>
                        @endif
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <span class="badge bg-light text-dark border align-self-start mb-2">{{ $menu->category->name }}</span>
                        <h5 class="fw-bold mb-1">{{ $menu->name }}</h5>
                        <p class="text-muted small flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($menu->description, 95) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold fs-6 text-dr-primary">{{ $menu->formatted_price }}</span>
                            <a href="{{ route('menus.show', $menu) }}" class="btn btn-sm btn-dr-outline">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card-dr p-5 text-center">
                    <i class="fa-solid fa-bowl-food fa-3x text-muted mb-3"></i>
                    <h5 class="fw-bold">Menu tidak ditemukan</h5>
                    <p class="text-muted small mb-3">Coba kata kunci atau kategori lain.</p>
                    <a href="{{ route('menus.index') }}" class="btn btn-dr-outline btn-sm">Reset Filter</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $menus->links() }}
    </div>
</div>
@endsection
