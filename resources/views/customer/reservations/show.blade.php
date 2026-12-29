@extends('layouts.customer')

@section('title', 'Detail Reservasi ' . $reservation->booking_code)

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <a href="{{ route('customer.reservations.index') }}" class="text-decoration-none small text-muted">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Reservasi Saya
            </a>
            <h2 class="fw-bold mb-0 mt-1">Kode Booking: <span class="text-dr-primary">{{ $reservation->booking_code }}</span></h2>
        </div>
        <span class="badge {{ $reservation->status_badge_class }} fs-6 px-3 py-2">
            {{ $reservation->status_label }}
        </span>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Info Reservasi & Riwayat Status --}}
        <div class="col-lg-7">
            <div class="card-dr p-4 mb-4">
                <h5 class="fw-bold mb-3">Informasi Reservasi</h5>
                <div class="row g-3 small">
                    <div class="col-6">
                        <div class="text-muted">Tanggal Kunjungan</div>
                        <div class="fw-semibold fs-6">{{ $reservation->reservation_date->translatedFormat('l, d F Y') }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Waktu</div>
                        <div class="fw-semibold fs-6">{{ $reservation->time_range }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Meja</div>
                        <div class="fw-semibold">Meja {{ $reservation->diningTable->table_number }} — {{ $reservation->diningTable->location }}</div>
                        <div class="text-muted">Kapasitas maks. {{ $reservation->diningTable->capacity }} orang</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Jumlah Tamu</div>
                        <div class="fw-semibold">{{ $reservation->guest_count }} orang</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Nominal DP Wajib</div>
                        <div class="fw-bold text-dr-primary fs-5">{{ $reservation->formatted_dp_amount }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Catatan Anda</div>
                        <div>{{ $reservation->customer_notes ?: '-' }}</div>
                    </div>
                    @if($reservation->admin_notes)
                        <div class="col-12">
                            <div class="alert alert-light border mb-0">
                                <div class="fw-semibold text-dark mb-1">Catatan Admin</div>
                                {{ $reservation->admin_notes }}
                            </div>
                        </div>
                    @endif
                </div>

                @if(in_array($reservation->status, ['pending', 'confirmed'], true))
                    <hr class="my-4">
                    <form method="POST" action="{{ route('customer.reservations.cancel', $reservation) }}" id="cancelForm">
                        @csrf
                        <div class="mb-2">
                            <label for="reason" class="form-label small fw-semibold">Batalkan Reservasi</label>
                            <input type="text" name="reason" id="reason" class="form-control form-control-sm" placeholder="Alasan pembatalan (opsional)">
                        </div>
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fa-solid fa-ban me-1"></i> Batalkan Reservasi Ini
                        </button>
                        <div class="text-muted mt-1" style="font-size: 0.78rem;">
                            Minimal pembatalan {{ $setting->cancellation_hours_before }} jam sebelum jadwal reservasi.
                        </div>
                    </form>
                @endif
            </div>

            {{-- Riwayat Status --}}
            <div class="card-dr p-4">
                <h5 class="fw-bold mb-3">Riwayat Status</h5>
                <ul class="list-unstyled mb-0">
                    @foreach($reservation->statusHistories as $history)
                        <li class="d-flex gap-3 pb-3 mb-3 border-bottom">
                            <div class="text-dr-primary pt-1"><i class="fa-solid fa-circle-dot"></i></div>
                            <div class="small flex-grow-1">
                                <div class="fw-semibold">
                                    {{ $history->old_status ? ucfirst($history->old_status) . ' → ' : '' }}{{ ucfirst($history->new_status) }}
                                </div>
                                <div class="text-muted">{{ $history->notes ?: '-' }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    {{ $history->created_at->translatedFormat('d M Y H:i') }} WIB
                                    @if($history->changedByUser)
                                        &bull; oleh {{ $history->changedByUser->name }}
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Kolom Kanan: Pembayaran DP --}}
        <div class="col-lg-5">
            <div class="card-dr p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-money-bill-transfer text-dr-primary me-2"></i>Pembayaran DP</h5>

                @php($latestPayment = $reservation->latestPayment)
                @php($canUploadDp = $reservation->status === 'pending' && (!$latestPayment || $latestPayment->payment_status === 'rejected'))

                <div class="bg-light rounded-3 p-3 mb-3 border small">
                    <div class="text-muted">Total DP yang harus dibayar</div>
                    <div class="fs-4 fw-bold text-dr-primary mb-2">{{ $reservation->formatted_dp_amount }}</div>
                    <div class="border-top pt-2">
                        <div><strong>Bank:</strong> {{ $setting->bank_name ?: '-' }}</div>
                        <div><strong>No. Rekening:</strong> {{ $setting->bank_account_number ?: '-' }}</div>
                        <div><strong>Atas Nama:</strong> {{ $setting->bank_account_holder ?: '-' }}</div>
                    </div>
                    @if($setting->qris_image_url)
                        <div class="mt-3 text-center">
                            <div class="fw-semibold mb-1">Atau Scan QRIS:</div>
                            <img src="{{ $setting->qris_image_url }}" alt="QRIS" class="img-fluid rounded border" style="max-width: 190px;">
                        </div>
                    @endif
                </div>

                @if($latestPayment && $latestPayment->payment_status === 'verified')
                    <div class="alert alert-success small mb-0">
                        <i class="fa-solid fa-circle-check me-1"></i>
                        <strong>Pembayaran DP Terverifikasi!</strong><br>
                        Terima kasih, pembayaran Anda telah diverifikasi oleh admin.
                    </div>
                @elseif($latestPayment && $latestPayment->payment_status === 'waiting_verification')
                    <div class="alert alert-warning small">
                        <i class="fa-solid fa-hourglass-half me-1"></i>
                        <strong>Menunggu Verifikasi Admin.</strong><br>
                        Bukti pembayaran Anda sedang diperiksa. Admin akan segera mengonfirmasi reservasi Anda.
                    </div>
                @elseif($latestPayment && $latestPayment->payment_status === 'rejected')
                    <div class="alert alert-danger small">
                        <i class="fa-solid fa-circle-xmark me-1"></i>
                        <strong>Bukti DP Sebelumnya Ditolak.</strong><br>
                        Alasan: {{ $latestPayment->verification_notes ?: 'Bukti pembayaran tidak valid.' }}<br>
                        Silakan unggah ulang bukti pembayaran yang benar di bawah ini.
                    </div>
                @endif

                @if($canUploadDp)
                    <form method="POST" action="{{ route('customer.reservations.payments.store', $reservation) }}" enctype="multipart/form-data" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="payment_method" class="form-label small fw-semibold">Metode Pembayaran</label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="bank_transfer">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                                <option value="e_wallet">E-Wallet</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="sender_name" class="form-label small fw-semibold">Nama Pengirim / Pemilik Akun</label>
                            <input type="text" name="sender_name" id="sender_name" value="{{ old('sender_name', auth()->user()->name) }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="proof_image" class="form-label small fw-semibold">Upload Bukti Transfer (JPG/PNG/PDF, maks. 2 MB)</label>
                            <input type="file" name="proof_image" id="proof_image" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                        </div>
                        <button type="submit" class="btn btn-dr-primary w-100 fw-semibold">
                            <i class="fa-solid fa-upload me-1"></i> Kirim Bukti Pembayaran DP
                        </button>
                    </form>
                @endif
            </div>

            {{-- Riwayat Upload Pembayaran --}}
            @if($reservation->payments->isNotEmpty())
                <div class="card-dr p-4">
                    <h6 class="fw-bold mb-3">Riwayat Pembayaran DP</h6>
                    @foreach($reservation->payments as $pay)
                        <div class="border rounded-3 p-3 mb-2 small">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold">{{ $pay->method_label }}</span>
                                <span class="badge {{ $pay->status_badge_class }}">{{ $pay->status_label }}</span>
                            </div>
                            <div class="text-muted">Pengirim: {{ $pay->sender_name ?: '-' }}</div>
                            <div class="text-muted">Nominal: {{ $pay->formatted_amount }}</div>
                            @if($pay->verification_notes)
                                <div class="text-muted mt-1">Catatan: {{ $pay->verification_notes }}</div>
                            @endif
                            @if($pay->proof_url)
                                <a href="{{ $pay->proof_url }}" target="_blank" class="btn btn-sm btn-light border mt-2">
                                    <i class="fa-regular fa-eye me-1"></i> Lihat Bukti
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Tampilkan konfirmasi SweetAlert2 sebelum membatalkan reservasi
const cancelForm = document.getElementById('cancelForm');
if (cancelForm) {
    cancelForm.addEventListener('submit', function (e) {
        e.preventDefault();
        Swal.fire({
            title: 'Batalkan Reservasi?',
            text: 'Apakah Anda yakin ingin membatalkan reservasi {{ $reservation->booking_code }}?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.isConfirmed) {
                cancelForm.submit();
            }
        });
    });
}
</script>
@endpush
