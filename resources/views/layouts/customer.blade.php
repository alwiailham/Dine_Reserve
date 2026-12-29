<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php($siteSetting = \App\Models\RestaurantSetting::current())
    <title>@yield('title', $siteSetting->restaurant_name) — {{ $siteSetting->restaurant_name }}</title>

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome 6 --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    {{-- Flatpickr --}}
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">

    <style>
        :root {
            --dr-primary: #2E7D32;
            --dr-primary-dark: #1B5E20;
            --dr-accent: #F59E0B;
            --dr-bg: #F8FAFC;
            --dr-text: #1E293B;
            --dr-card: #FFFFFF;
            --dr-border: #E2E8F0;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--dr-bg);
            color: var(--dr-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main { flex: 1; }
        .navbar-dr {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--dr-border);
        }
        .brand-mark {
            width: 36px;
            height: 36px;
            background-color: var(--dr-primary);
            color: #FFFFFF;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-dr-primary {
            background-color: var(--dr-primary);
            border-color: var(--dr-primary);
            color: #FFFFFF;
        }
        .btn-dr-primary:hover {
            background-color: var(--dr-primary-dark);
            border-color: var(--dr-primary-dark);
            color: #FFFFFF;
        }
        .btn-dr-outline {
            border-color: var(--dr-primary);
            color: var(--dr-primary);
            background-color: transparent;
        }
        .btn-dr-outline:hover {
            background-color: var(--dr-primary);
            color: #FFFFFF;
        }
        .text-dr-primary { color: var(--dr-primary) !important; }
        .text-dr-accent { color: var(--dr-accent) !important; }
        .bg-dr-soft { background-color: #E8F5E9; }
        .card-dr {
            background-color: var(--dr-card);
            border: 1px solid var(--dr-border);
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .menu-card-img {
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 13px;
            border-top-right-radius: 13px;
        }
        .nav-link.active {
            color: var(--dr-primary) !important;
            font-weight: 600;
        }
        .footer-dr {
            background-color: #FFFFFF;
            border-top: 1px solid var(--dr-border);
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Navbar Pelanggan --}}
    <nav class="navbar navbar-expand-lg navbar-dr sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('home') }}">
                <span class="brand-mark"><i class="fa-solid fa-utensils fa-sm"></i></span>
                <span>{{ $siteSetting->restaurant_name }}</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}" href="{{ route('menus.index') }}">Menu</a>
                    </li>
                    @auth
                        @if(auth()->user()->isCustomer())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('customer.reservations.*') ? 'active' : '' }}" href="{{ route('customer.reservations.index') }}">Reservasi Saya</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}" href="{{ route('customer.profile.edit') }}">Profil</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                        </li>
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-dr-primary btn-sm px-3">
                                <i class="fa-solid fa-gauge me-1"></i> Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('customer.reservations.create') }}" class="btn btn-dr-primary btn-sm px-3">
                                <i class="fa-regular fa-calendar-plus me-1"></i> Reservasi Meja
                            </a>
                            <form method="POST" action="{{ route('customer.logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm px-3">
                                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('customer.login') }}" class="btn btn-dr-outline btn-sm px-3">Login</a>
                        <a href="{{ route('customer.register') }}" class="btn btn-dr-primary btn-sm px-3">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        {{-- Alert Validasi & Flash Message --}}
        <div class="container mt-3">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="fw-semibold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i> Mohon periksa kembali data berikut:</div>
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer-dr mt-5 py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-5">
                    <div class="d-flex align-items-center gap-2 fw-bold mb-2">
                        <span class="brand-mark"><i class="fa-solid fa-utensils fa-sm"></i></span>
                        <span>{{ $siteSetting->restaurant_name }}</span>
                    </div>
                    <p class="text-muted small mb-0">{{ $siteSetting->address }}</p>
                    <p class="text-muted small mb-0"><i class="fa-regular fa-clock me-1"></i> {{ $siteSetting->operating_hours }} | <i class="fa-solid fa-phone ms-2 me-1"></i> {{ $siteSetting->phone }}</p>
                </div>
                <div class="col-md-4 text-md-center small">
                    <a href="{{ route('home') }}" class="text-decoration-none text-muted me-3">Home</a>
                    <a href="{{ route('menus.index') }}" class="text-decoration-none text-muted me-3">Menu</a>
                    <a href="{{ route('about') }}" class="text-decoration-none text-muted me-3">About</a>
                    <a href="{{ route('contact') }}" class="text-decoration-none text-muted">Contact</a>
                </div>
                <div class="col-md-3 text-md-end small text-muted">
                    &copy; {{ date('Y') }} {{ $siteSetting->restaurant_name }}.<br>
                    <a href="{{ route('admin.login') }}" class="text-decoration-none text-muted">Portal Admin</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Bootstrap 5.3 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Flatpickr --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        // Tampilkan notifikasi pop-up SweetAlert2 untuk flash message success, warning, atau error
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                confirmButtonColor: '#2E7D32'
            });
        @endif
        @if(session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: @json(session('warning')),
                confirmButtonColor: '#F59E0B'
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: @json(session('error')),
                confirmButtonColor: '#d33'
            });
        @endif
    </script>
    @stack('scripts')
</body>
</html>
