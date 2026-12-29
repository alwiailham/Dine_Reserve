@extends('layouts.admin')

@section('title', 'Manajemen Menu')
@section('page-title', 'Katalog Menu')
@section('page-subtitle', 'Kelola daftar makanan dan minuman restoran')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.menus.create') }}" class="btn btn-dr-primary">
        <i class="fa-solid fa-plus me-1"></i> Tambah Menu
    </a>
</div>

<div class="card-dr p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable">
            <thead class="table-light small">
                <tr>
                    <th>Gambar</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menus as $menu)
                    <tr>
                        <td style="width: 70px;">
                            @if($menu->image_url)
                                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="rounded" style="width: 56px; height: 42px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width:56px;height:42px;"><i class="fa-solid fa-utensils fa-xs"></i></div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $menu->name }}</div>
                            @if($menu->is_featured)
                                <span class="badge bg-warning text-dark" style="font-size:0.68rem;"><i class="fa-solid fa-star me-1"></i>Unggulan</span>
                            @endif
                        </td>
                        <td>{{ $menu->category->name }}</td>
                        <td class="fw-semibold">{{ $menu->formatted_price }}</td>
                        <td>
                            <span class="badge {{ $menu->isAvailable() ? 'bg-success' : 'bg-danger' }}">
                                {{ $menu->isAvailable() ? 'Tersedia' : 'Tidak Tersedia' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.menus.show', $menu) }}" class="btn btn-sm btn-outline-secondary"><i class="fa-regular fa-eye"></i></a>
                            <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" class="d-inline confirm-delete" data-message="Hapus menu {{ $menu->name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
