@extends('layouts.customer')

@section('title', 'Login Pelanggan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card-dr p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="brand-mark mb-2" style="width:46px;height:46px;"><i class="fa-solid fa-user"></i></span>
                    <h4 class="fw-bold mb-1">Login Pelanggan</h4>
                    <p class="text-muted small mb-0">Masuk untuk memesan meja dan memantau reservasi Anda.</p>
                </div>

                <form method="POST" action="{{ route('customer.login.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                            <button class="btn btn-outline-secondary toggle-pw" type="button" data-target="password" title="Tampilkan/Sembunyikan Password">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dr-primary w-100 py-2 fw-semibold">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk
                    </button>
                </form>

                <hr class="my-4">
                <p class="text-center small text-muted mb-0">
                    Belum punya akun?
                    <a href="{{ route('customer.register') }}" class="text-dr-primary fw-semibold text-decoration-none">Daftar Sekarang</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.toggle-pw').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
});
</script>
@endpush
