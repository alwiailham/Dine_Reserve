@extends('layouts.admin')

@section('title', 'Kategori Menu')
@section('page-title', 'Kategori Menu')
@section('page-subtitle', 'Kelola pengelompokan katalog makanan dan minuman')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.categories.create') }}" class="btn btn-dr-primary">
        <i class="fa-solid fa-plus me-1"></i> Tambah Kategori
    </a>
</div>

<div class="card-dr p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable">
            <thead class="table-light small">
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Menu</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td class="small text-muted">{{ $category->description ?: '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $category->menus_count }} menu</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.categories.toggle', $category) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="badge border-0 {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}" style="cursor:pointer;">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline confirm-delete" data-message="Hapus kategori {{ $category->name }}?">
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
