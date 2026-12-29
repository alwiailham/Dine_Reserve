@extends('layouts.admin')

@section('title', 'Detail Menu')
@section('page-title', 'Detail Menu')
@section('page-subtitle', $menu->name)

@section('content')
<div class="card-dr p-4">
    <div class="row g-4">
        <div class="col-md-5">
            @if($menu->image_url)
                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="img-fluid rounded-3 w-100" style="max-height: 320px; object-fit: cover;">
            @else
                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="height: 260px;"><i class="fa-solid fa-utensils fa-3x"></i></div>
            @endif
        </div>
        <div class="col-md-7">
            <div class="mb-2">
                <span class="badge bg-light text-dark border">{{ $menu->category->name }}</span>
                <span class="badge {{ $menu->isAvailable() ? 'bg-success' : 'bg-danger' }}">{{ $menu->isAvailable() ? 'Tersedia' : 'Tidak Tersedia' }}</span>
                @if($menu->is_featured)<span class="badge bg-warning text-dark">Unggulan</span>@endif
            </div>
            <h3 class="fw-bold">{{ $menu->name }}</h3>
            <h4 class="text-success fw-bold mb-3">{{ $menu->formatted_price }}</h4>
            <p class="text-muted">{{ $menu->description ?: 'Tidak ada deskripsi.' }}</p>
            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-dr-primary"><i class="fa-solid fa-pen me-1"></i> Edit Menu</a>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
