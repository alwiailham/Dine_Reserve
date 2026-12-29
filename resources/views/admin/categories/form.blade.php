@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-subtitle', 'Formulir kategori menu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-dr p-4">
            <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
                @csrf
                @if($category->exists) @method('PUT') @endif

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label small fw-semibold">Deskripsi (Opsional)</label>
                    <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label small" for="is_active">Aktifkan kategori (tampil di katalog publik)</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dr-primary px-4">Simpan</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
