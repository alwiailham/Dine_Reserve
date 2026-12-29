@extends('layouts.customer')

@section('title', 'Buat Reservasi Meja')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Reservasi Meja</h1>
        <p class="text-muted mb-0">Pilih tanggal, jam, dan jumlah tamu untuk melihat meja yang tersedia.</p>
    </div>

    {{-- Langkah 1: Pencarian Ketersediaan --}}
    <div class="card-dr p-4 mb-4">
        <h5 class="fw-bold mb-3"><span class="badge bg-success me-2">1</span> Cek Ketersediaan Meja</h5>
        <form method="GET" action="{{ route('customer.reservations.create') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="reservation_date" class="form-label small fw-semibold">Tanggal Reservasi</label>
                <input type="text" name="reservation_date" id="reservation_date" value="{{ $searchDate }}" class="form-control bg-white" required readonly>
            </div>
            <div class="col-md-3">
                <label for="start_time" class="form-label small fw-semibold">Jam Mulai (WIB)</label>
                <select name="start_time" id="start_time" class="form-select" required>
                    @foreach($timeSlots as $slot)
                        <option value="{{ $slot }}" {{ $searchTime === $slot ? 'selected' : '' }}>{{ $slot }} WIB</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="guest_count" class="form-label small fw-semibold">Jumlah Tamu</label>
                <input type="number" name="guest_count" id="guest_count" value="{{ $searchGuests }}" min="1" max="30" class="form-control" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-dr-primary w-100">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Cari Meja Tersedia
                </button>
            </div>
        </form>
        <div class="small text-muted mt-3">
            <i class="fa-solid fa-circle-info text-dr-primary me-1"></i>
            Durasi standar reservasi: <strong>{{ $setting->reservation_duration_minutes }} menit</strong> |
            Jam operasional: <strong>{{ $setting->operating_hours }}</strong> |
            DP wajib: <strong>{{ $setting->formatted_dp_amount }}</strong> (dibayar setelah memilih meja).
        </div>
    </div>

    @if($scheduleError)
        <div class="alert alert-warning border-0 shadow-sm">
            <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $scheduleError }}
        </div>
    @endif

    {{-- Langkah 2: Pilih Meja & Konfirmasi --}}
    @if(!is_null($availableTables))
        <div class="card-dr p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <h5 class="fw-bold mb-0"><span class="badge bg-success me-2">2</span> Pilih Meja Tersedia</h5>
                <span class="badge bg-light text-dark border px-3 py-2">
                    {{ \Carbon\Carbon::parse($searchDate)->translatedFormat('d M Y') }} &bull;
                    {{ substr($searchTime, 0, 5) }} - {{ substr($endTime, 0, 5) }} WIB &bull;
                    {{ $searchGuests }} Tamu
                </span>
            </div>

            @if($availableTables->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="fa-regular fa-calendar-xmark fa-3x mb-3"></i>
                    <h5 class="fw-bold text-dark">Tidak Ada Meja Tersedia</h5>
                    <p class="small mb-0">Seluruh meja yang sesuai kapasitas sudah terpesan atau sedang perawatan pada waktu tersebut. Silakan pilih jam atau tanggal lain.</p>
                </div>
            @else
                <form method="POST" action="{{ route('customer.reservations.store') }}" id="bookingForm">
                    @csrf
                    <input type="hidden" name="reservation_date" value="{{ $searchDate }}">
                    <input type="hidden" name="start_time" value="{{ substr($searchTime, 0, 5) }}">
                    <input type="hidden" name="guest_count" value="{{ $searchGuests }}">

                    <div class="row g-3 mb-4">
                        @foreach($availableTables as $table)
                            <div class="col-md-6 col-lg-4">
                                <label class="card-dr p-3 w-100 h-100 table-option" style="cursor: pointer;">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="radio" name="dining_table_id" value="{{ $table->id }}" class="form-check-input mt-0" required>
                                            <span class="fw-bold fs-5">Meja {{ $table->table_number }}</span>
                                        </div>
                                        <span class="badge bg-dr-soft text-dr-primary">{{ $table->location }}</span>
                                    </div>
                                    <div class="small text-muted mb-2">
                                        <i class="fa-solid fa-users me-1"></i> Kapasitas maks. <strong>{{ $table->capacity }} orang</strong>
                                    </div>
                                    @if($table->features->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($table->features as $feature)
                                                <span class="badge bg-light text-secondary border fw-normal">{{ $feature->name }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <div class="mb-4">
                        <label for="customer_notes" class="form-label small fw-semibold">Catatan Khusus (Opsional)</label>
                        <textarea name="customer_notes" id="customer_notes" rows="2" class="form-control" placeholder="Contoh: Perayaan ulang tahun, butuh kursi bayi, dll.">{{ old('customer_notes') }}</textarea>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-4 border">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-8 small">
                                <div class="fw-semibold text-dark mb-1">Ringkasan Pembayaran DP</div>
                                <div class="text-muted">
                                    Setelah reservasi dibuat, Anda akan diarahkan ke halaman detail untuk mentransfer DP dan mengunggah bukti pembayaran.
                                    Reservasi baru akan <strong>dikonfirmasi admin setelah DP diverifikasi</strong>.
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="small text-muted">Nominal DP Wajib</div>
                                <div class="fs-4 fw-bold text-dr-primary">{{ $setting->formatted_dp_amount }}</div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dr-primary btn-lg px-4">
                        <i class="fa-solid fa-check-circle me-1"></i> Konfirmasi & Lanjut Bayar DP
                    </button>
                </form>
            @endif
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Inisialisasi date picker Flatpickr dan kunci agar tanggal lampau tidak bisa dipilih
    flatpickr('#reservation_date', {
        dateFormat: 'Y-m-d',
        minDate: 'today',
        defaultDate: '{{ $searchDate }}'
    });

    // Beri highlight visual saat kartu meja dipilih
    document.querySelectorAll('input[name="dining_table_id"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.table-option').forEach(el => {
                el.style.borderColor = '#E2E8F0';
                el.style.backgroundColor = '#FFFFFF';
            });
            if (radio.checked) {
                const card = radio.closest('.table-option');
                card.style.borderColor = '#2E7D32';
                card.style.backgroundColor = '#F1F8E9';
            }
        });
    });

    // Konfirmasi SweetAlert2 sebelum kirim reservasi
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function (e) {
            const selected = bookingForm.querySelector('input[name="dining_table_id"]:checked');
            if (!selected) return;
            e.preventDefault();
            Swal.fire({
                title: 'Buat Reservasi?',
                html: 'Setelah ini silakan bayar DP sebesar <strong>{{ $setting->formatted_dp_amount }}</strong> dan unggah bukti transfer agar admin dapat mengonfirmasi reservasi.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2E7D32',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Buat Reservasi',
                cancelButtonText: 'Periksa Lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    bookingForm.submit();
                }
            });
        });
    }
</script>
@endpush
