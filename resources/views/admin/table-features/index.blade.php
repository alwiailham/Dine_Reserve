@extends('layouts.admin')

@section('title', 'Fitur Meja')
@section('page-title', 'Fitur Meja')
@section('page-subtitle', 'Kelola fasilitas opsional meja restoran')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.table-features.create') }}" class="btn btn-dr-primary">
        <i class="fa-solid fa-plus me-1"></i> Tambah Fitur
    </a>
</div>

<div class="card-dr p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable">
            <thead class="table-light small">
                <tr>
                    <th>#</th>
                    <th>Nama Fitur</th>
                    <th>Deskripsi</th>
                    <th>Dipakai di Meja</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($features as $feature)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $feature->name }}</td>
                        <td class="small text-muted">{{ $feature->description ?: '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $feature->tables_count }} meja</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.table-features.edit', $feature) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('admin.table-features.destroy', $feature) }}" class="d-inline confirm-delete" data-message="Hapus fitur {{ $feature->name }}?">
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
