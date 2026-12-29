<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php($siteSetting = \App\Models\RestaurantSetting::current())
    <title>@yield('title', 'Admin Panel') — {{ $siteSetting->restaurant_name }}</title>

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome 6 --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    {{-- DataTables Bootstrap 5 CSS --}}
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --dr-primary: #2E7D32;
            --dr-primary-dark: #1B5E20;
            --dr-accent: #F59E0B;
            --dr-bg: #F8FAFC;
            --dr-text: #1E293B;
            --dr-border: #E2E8F0;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--dr-bg);
            color: var(--dr-text);
        }
        .sidebar-dr {
            width: 255px;
            min-height: 100vh;
            background-color: #FFFFFF;
            border-right: 1px solid var(--dr-border);
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            color: #475569;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all .15s ease;
        }
        .sidebar-link:hover {
            background-color: #F1F5F9;
            color: var(--dr-primary);
        }
        .sidebar-link.active {
            background-color: #E8F5E9;
            color: var(--dr-primary);
            font-weight: 600;
        }
        .brand-mark {
            width: 34px;
            height: 34px;
            background-color: var(--dr-primary);
            color: #FFFFFF;
            border-radius: 9px;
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
        .card-dr {
            background-color: #FFFFFF;
            border: 1px solid var(--dr-border);
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .topbar-dr {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--dr-border);
        }
        @media (max-width: 991.98px) {
            .sidebar-dr {
                width: 100%;
                min-height: auto;
                border-right: 0;
                border-bottom: 1px solid var(--dr-border);
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-lg-flex">
        {{-- Sidebar Admin --}}
        <aside class="sidebar-dr p-3 flex-shrink-0">
            <div class="d-flex align-items-center justify-content-between mb-4 px-1">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none fw-bold text-dark">
                    <span class="brand-mark"><i class="fa-solid fa-utensils fa-sm"></i></span>
                    <span>DineReserve <span class="badge bg-success-subtle text-success fw-normal ms-1">Admin</span></span>
                </a>
                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenuCollapse">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>

            <div class="collapse d-lg-block" id="adminMenuCollapse">
                <nav class="d-flex flex-column gap-1">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-pie fa-fw"></i> Dashboard
                    </a>
                    <div class="text-uppercase text-muted fw-semibold px-2 pt-3 pb-1" style="font-size: 0.72rem; letter-spacing: .04em;">Operasional</div>
                    <a href="{{ route('admin.reservations.index') }}" class="sidebar-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                        <i class="fa-regular fa-calendar-check fa-fw"></i> Reservasi & DP
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users fa-fw"></i> Pelanggan
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-lines fa-fw"></i> Laporan
                    </a>

                    <div class="text-uppercase text-muted fw-semibold px-2 pt-3 pb-1" style="font-size: 0.72rem; letter-spacing: .04em;">Master Data</div>
                    <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-tags fa-fw"></i> Kategori Menu
                    </a>
                    <a href="{{ route('admin.menus.index') }}" class="sidebar-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-burger fa-fw"></i> Katalog Menu
                    </a>
                    <a href="{{ route('admin.tables.index') }}" class="sidebar-link {{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-chair fa-fw"></i> Meja Restoran
                    </a>
                    <a href="{{ route('admin.table-features.index') }}" class="sidebar-link {{ request()->routeIs('admin.table-features.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-star fa-fw"></i> Fitur Meja
                    </a>

                    <div class="text-uppercase text-muted fw-semibold px-2 pt-3 pb-1" style="font-size: 0.72rem; letter-spacing: .04em;">Konfigurasi</div>
                    <a href="{{ route('admin.settings.edit') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-gear fa-fw"></i> Pengaturan Restoran
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                        <i class="fa-solid fa-arrow-up-right-from-square fa-fw"></i> Lihat Website
                    </a>
                </nav>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-grow-1 min-vh-100 d-flex flex-column">
            <header class="topbar-dr px-4 py-3 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-0 fw-bold">@yield('page-title', 'Dashboard')</h5>
                    <small class="text-muted">@yield('page-subtitle', 'Panel pengelolaan DineReserve')</small>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none sm-block d-md-block">
                        <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Administrator</div>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <div class="fw-semibold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i> Terjadi kesalahan validasi:</div>
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="px-4 py-3 text-muted small border-top bg-white">
                &copy; {{ date('Y') }} {{ $siteSetting->restaurant_name }} — Admin Panel
            </footer>
        </div>
    </div>

    {{-- jQuery (dibutuhkan oleh DataTables) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- Bootstrap 5.3 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- DataTables JS --}}
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <script>
        // Inisialisasi DataTables berbahasa Indonesia untuk seluruh tabel dengan class .datatable
        $(document).ready(function () {
            $('.datatable').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    }
                }
            });
        });

        // Konfirmasi hapus dengan SweetAlert2
        document.addEventListener('submit', function (e) {
            const form = e.target.closest('.confirm-delete');
            if (!form) return;
            e.preventDefault();
            Swal.fire({
                title: 'Hapus data ini?',
                text: form.dataset.message || 'Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Tampilkan notifikasi pop-up SweetAlert2 berdasarkan flash message session Laravel
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                confirmButtonColor: '#2E7D32'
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
