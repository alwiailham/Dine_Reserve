@extends('layouts.admin')

@section('title', $table->exists ? 'Edit Meja' : 'Tambah Meja')
@section('page-title', $table->exists ? 'Edit Meja' : 'Tambah Meja')
@section('page-subtitle', 'Formulir data meja restoran')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-dr p-4">
            <form method="POST" action="{{ $table->exists ? route('admin.tables.update', $table) : route('admin.tables.store') }}">
                @csrf
                @if($table->exists) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="table_number" class="form-label small fw-semibold">Nomor Meja</label>
                        <input type="text" name="table_number" id="table_number" value="{{ old('table_number', $table->table_number) }}" class="form-control" placeholder="Contoh: T10" required>
                    </div>
                    <div class="col-md-6">
                        <label for="capacity" class="form-label small fw-semibold">Kapasitas (orang)</label>
                        <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $table->capacity) }}" min="1" max="30" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="location" class="form-label small fw-semibold">Lokasi</label>
                        <select name="location" id="location" class="form-select" required>
                            @foreach(['Indoor', 'Outdoor', 'VIP'] as $loc)
                                <option value="{{ $loc }}" {{ old('location', $table->location) === $loc ? 'selected' : '' }}>{{ $loc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label small fw-semibold">Status Meja</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="available" {{ old('status', $table->status) === 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="maintenance" {{ old('status', $table->status) === 'maintenance' ? 'selected' : '' }}>Perawatan (Maintenance)</option>
                            <option value="inactive" {{ old('status', $table->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Fitur Meja (Opsional)</label>
                        <div class="row g-2">
                            @forelse($features as $feature)
                                <div class="col-sm-6">
                                    <div class="form-check border rounded p-2 ps-5">
                                        <input class="form-check-input" type="checkbox" name="features[]" value="{{ $feature->id }}" id="feat_{{ $feature->id }}"
                                            {{ in_array($feature->id, old('features', $selectedFeatures)) ? 'checked' : '' }}>
                                        <label class="form-check-label small fw-medium" for="feat_{{ $feature->id }}">
                                            {{ $feature->name }}
                                        </label>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-muted small">Belum ada fitur meja. Tambahkan di menu Fitur Meja.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-dr-primary px-4">Simpan Meja</button>
                    <a href="{{ route('admin.tables.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
