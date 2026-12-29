@extends('layouts.admin')

@section('title', $feature->exists ? 'Edit Fitur Meja' : 'Tambah Fitur Meja')
@section('page-title', $feature->exists ? 'Edit Fitur Meja' : 'Tambah Fitur Meja')
@section('page-subtitle', 'Formulir fasilitas meja')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-dr p-4">
            <form method="POST" action="{{ $feature->exists ? route('admin.table-features.update', $feature) : route('admin.table-features.store') }}">
                @csrf
                @if($feature->exists) @method('PUT') @endif

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Fitur</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $feature->name) }}" class="form-control" placeholder="Contoh: Dekat Jendela" required>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label small fw-semibold">Deskripsi (Opsional)</label>
                    <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $feature->description) }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dr-primary px-4">Simpan</button>
                    <a href="{{ route('admin.table-features.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
