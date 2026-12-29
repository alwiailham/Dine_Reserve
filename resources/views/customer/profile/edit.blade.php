@extends('layouts.customer')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-1">Profil Saya</h1>
    <p class="text-muted mb-4">Kelola informasi akun dan password Anda.</p>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card-dr p-4">
                <h5 class="fw-bold mb-3">Informasi Pribadi</h5>
                <form method="POST" action="{{ route('customer.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label for="phone" class="form-label small fw-semibold">Nomor Telepon</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dr-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-dr p-4">
                <h5 class="fw-bold mb-3">Ubah Password</h5>
                <form method="POST" action="{{ route('customer.profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password Baru</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-secondary px-4">
                        <i class="fa-solid fa-key me-1"></i> Perbarui Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
