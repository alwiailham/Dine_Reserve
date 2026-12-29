@extends('layouts.customer')

@section('title', 'Daftar Akun Pelanggan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card-dr p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="brand-mark mb-2" style="width:46px;height:46px;"><i class="fa-solid fa-user-plus"></i></span>
                    <h4 class="fw-bold mb-1">Buat Akun Pelanggan</h4>
                    <p class="text-muted small mb-0">Daftar gratis untuk melakukan reservasi meja online.</p>
                </div>

                <form method="POST" action="{{ route('customer.register.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Budi Santoso" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                    </div>

                    <button type="submit" class="btn btn-dr-primary w-100 py-2 fw-semibold">
                        <i class="fa-solid fa-check me-1"></i> Daftar Sekarang
                    </button>
                </form>

                <hr class="my-4">
                <p class="text-center small text-muted mb-0">
                    Sudah punya akun?
                    <a href="{{ route('customer.login') }}" class="text-dr-primary fw-semibold text-decoration-none">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
