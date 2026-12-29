@extends('layouts.admin')

@section('title', $menu->exists ? 'Edit Menu' : 'Tambah Menu')
@section('page-title', $menu->exists ? 'Edit Menu' : 'Tambah Menu')
@section('page-subtitle', 'Formulir katalog makanan/minuman')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-dr p-4">
            <form method="POST" action="{{ $menu->exists ? route('admin.menus.update', $menu) : route('admin.menus.store') }}" enctype="multipart/form-data">
                @csrf
                @if($menu->exists) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label small fw-semibold">Nama Menu</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $menu->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="category_id" class="form-label small fw-semibold">Kategori</label>
                        <select name="category_id" id="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $menu->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="price" class="form-label small fw-semibold">Harga (Rp)</label>
                        <input type="number" name="price" id="price" value="{{ old('price', $menu->price ? (int)$menu->price : '') }}" min="0" step="500" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="availability" class="form-label small fw-semibold">Status Ketersediaan</label>
                        <select name="availability" id="availability" class="form-select" required>
                            <option value="available" {{ old('availability', $menu->availability) === 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="unavailable" {{ old('availability', $menu->availability) === 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label small fw-semibold">Deskripsi</label>
                        <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $menu->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label for="image" class="form-label small fw-semibold">Upload Gambar (JPG/PNG/WEBP, maks. 2 MB)</label>
                        <input type="file" name="image" id="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if($menu->image_url)
                            <div class="mt-2">
                                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="rounded border" style="height: 110px; object-fit: cover;">
                            </div>
                        @endif
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $menu->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_featured">Tampilkan sebagai Menu Unggulan di halaman Home</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-dr-primary px-4">Simpan Menu</button>
                    <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
