@extends('layouts.admin')

@section('title', 'Manajemen Meja')
@section('page-title', 'Meja Restoran')
@section('page-subtitle', 'Kelola nomor meja, kapasitas, lokasi, status, dan fitur meja')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.tables.create') }}" class="btn btn-dr-primary">
        <i class="fa-solid fa-plus me-1"></i> Tambah Meja
    </a>
</div>

<div class="card-dr p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable">
            <thead class="table-light small">
                <tr>
                    <th>Nomor Meja</th>
                    <th>Kapasitas</th>
                    <th>Lokasi</th>
                    <th>Fitur</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tables as $table)
                    <tr>
                        <td class="fw-bold">{{ $table->table_number }}</td>
                        <td>{{ $table->capacity }} orang</td>
                        <td>{{ $table->location }}</td>
                        <td>
                            @forelse($table->features as $feat)
                                <span class="badge bg-light text-secondary border fw-normal">{{ $feat->name }}</span>
                            @empty
                                <span class="text-muted small">-</span>
                            @endforelse
                        </td>
                        <td><span class="badge {{ $table->status_badge_class }}">{{ $table->status_label }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.tables.edit', $table) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('admin.tables.destroy', $table) }}" class="d-inline confirm-delete" data-message="Hapus meja {{ $table->table_number }}?">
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
