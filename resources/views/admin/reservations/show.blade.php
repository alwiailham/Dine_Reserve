@extends('layouts.admin')

@section('title', 'Detail Reservasi ' . $reservation->booking_code)
@section('page-title', 'Detail Reservasi: ' . $reservation->booking_code)
@section('page-subtitle', 'Verifikasi pembayaran DP dan kelola transisi status reservasi')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-4">
    {{-- Kolom Kiri: Data Reservasi, Aksi Status, & Riwayat Perubahan --}}
    {{-- Info Reservasi & Pelanggan --}}
    <div class="col-lg-6">
        <div class="card-dr p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Data Reservasi</h5>
                <span class="badge {{ $reservation->status_badge_class }} fs-6">{{ $reservation->status_label }}</span>
            </div>
            <div class="row g-3 small">
                <div class="col-6">
                    <div class="text-muted">Pelanggan</div>
                    <div class="fw-semibold">{{ $reservation->user->name }}</div>
                    <div class="text-muted">{{ $reservation->user->email }}</div>
                    <div class="text-muted">{{ $reservation->user->phone }}</div>
                </div>
                <div class="col-6">
                    <div class="text-muted">Jadwal Kunjungan</div>
                    <div class="fw-semibold">{{ $reservation->reservation_date->translatedFormat('l, d M Y') }}</div>
                    <div class="text-muted">{{ $reservation->time_range }}</div>
                </div>
                <div class="col-6">
                    <div class="text-muted">Meja & Lokasi</div>
                    <div class="fw-semibold">Meja {{ $reservation->diningTable->table_number }} ({{ $reservation->diningTable->location }})</div>
                    <div class="text-muted">Kapasitas: {{ $reservation->diningTable->capacity }} orang | Tamu: {{ $reservation->guest_count }}</div>
                </div>
                <div class="col-6">
                    <div class="text-muted">Nominal DP Wajib</div>
                    <div class="fw-bold text-success fs-5">{{ $reservation->formatted_dp_amount }}</div>
                </div>
                <div class="col-12">
                    <div class="text-muted">Catatan Pelanggan</div>
                    <div>{{ $reservation->customer_notes ?: '-' }}</div>
                </div>
                @if($reservation->admin_notes)
                    <div class="col-12">
                        <div class="text-muted">Catatan Admin</div>
                        <div class="fw-semibold">{{ $reservation->admin_notes }}</div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Aksi Transisi Status --}}
        <div class="card-dr p-4 mb-4">
            <h6 class="fw-bold mb-3">Ubah Status Reservasi</h6>
            @if(empty(\App\Models\Reservation::ALLOWED_TRANSITIONS[$reservation->status] ?? []))
                <div class="alert alert-light border small mb-0">
                    Reservasi berada pada status akhir (<strong>{{ $reservation->status_label }}</strong>) dan tidak dapat diubah lagi.
                </div>
            @else
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @if($reservation->canTransitionTo('seated'))
                        <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="seated">
                            <input type="hidden" name="notes" value="Pelanggan telah datang dan menempati meja.">
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-chair me-1"></i> Tandai Sudah Datang (Seated)</button>
                        </form>
                    @endif
                    @if($reservation->canTransitionTo('completed'))
                        <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="completed">
                            <input type="hidden" name="notes" value="Reservasi selesai.">
                            <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-flag-checkered me-1"></i> Tandai Selesai (Completed)</button>
                        </form>
                    @endif
                </div>

                @if($reservation->canTransitionTo('rejected') || $reservation->canTransitionTo('cancelled'))
                    <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}" class="border-top pt-3">
                        @csrf @method('PATCH')
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Catatan / Alasan Penolakan atau Pembatalan</label>
                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="Wajib diisi jika menolak reservasi">
                        </div>
                        <div class="d-flex gap-2">
                            @if($reservation->canTransitionTo('rejected'))
                                <button type="submit" name="status" value="rejected" class="btn btn-danger btn-sm">Tolak Reservasi</button>
                            @endif
                            @if($reservation->canTransitionTo('cancelled'))
                                <button type="submit" name="status" value="cancelled" class="btn btn-dark btn-sm">Batalkan Reservasi</button>
                            @endif
                        </div>
                    </form>
                @endif
            @endif
        </div>

        {{-- Audit Trail --}}
        <div class="card-dr p-4">
            <h6 class="fw-bold mb-3">Riwayat Perubahan Status</h6>
            <ul class="list-unstyled mb-0 small">
                @foreach($reservation->statusHistories as $h)
                    <li class="border-bottom pb-2 mb-2">
                        <div class="fw-semibold">{{ $h->old_status ? ucfirst($h->old_status) . ' → ' : '' }}{{ ucfirst($h->new_status) }}</div>
                        <div class="text-muted">{{ $h->notes ?: '-' }}</div>
                        <div class="text-muted" style="font-size:0.74rem;">
                            {{ $h->created_at->translatedFormat('d M Y H:i') }} WIB
                            @if($h->changedByUser) &bull; {{ $h->changedByUser->name }} @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Kolom Kanan: Verifikasi Bukti Pembayaran DP --}}
    <div class="col-lg-6">
        <div class="card-dr p-4">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-money-check-dollar text-success me-2"></i>Verifikasi Pembayaran DP</h5>

            @forelse($reservation->payments as $payment)
                <div class="border rounded-3 p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold">{{ $payment->method_label }} — {{ $payment->formatted_amount }}</span>
                        <span class="badge {{ $payment->status_badge_class }}">{{ $payment->status_label }}</span>
                    </div>
                    <div class="small text-muted mb-2">
                        <div>Pengirim: <strong class="text-dark">{{ $payment->sender_name ?: '-' }}</strong></div>
                        <div>Waktu Upload: {{ $payment->paid_at ? $payment->paid_at->translatedFormat('d M Y H:i') . ' WIB' : '-' }}</div>
                        @if($payment->verifier)
                            <div>Diverifikasi oleh: {{ $payment->verifier->name }} ({{ $payment->verified_at?->translatedFormat('d M Y H:i') }} WIB)</div>
                        @endif
                        @if($payment->verification_notes)
                            <div>Catatan Verifikasi: {{ $payment->verification_notes }}</div>
                        @endif
                    </div>

                    @if($payment->proof_url)
                        <div class="mb-3">
                            @if($payment->isPdfProof())
                                <a href="{{ $payment->proof_url }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="fa-solid fa-file-pdf me-1"></i> Buka Bukti PDF
                                </a>
                            @else
                                <a href="{{ $payment->proof_url }}" target="_blank">
                                    <img src="{{ $payment->proof_url }}" alt="Bukti DP" class="img-fluid rounded border" style="max-height: 280px;">
                                </a>
                            @endif
                        </div>
                    @endif

        {{-- Form Verifikasi Bukti DP (hanya tampil jika bukti belum diproses) --}}
                    @if($payment->payment_status === 'waiting_verification')
                        <form method="POST" action="{{ route('admin.reservations.payments.verify', [$reservation, $payment]) }}" class="border-top pt-3">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Catatan Verifikasi (wajib diisi jika menolak)</label>
                                <input type="text" name="verification_notes" class="form-control form-control-sm" placeholder="Contoh: Nominal sesuai / Bukti buram">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">
                                    <i class="fa-solid fa-check me-1"></i> Verifikasi & Konfirmasi Reservasi
                                </button>
                                <button type="submit" name="action" value="reject" class="btn btn-outline-danger btn-sm">
                                    <i class="fa-solid fa-xmark me-1"></i> Tolak Bukti DP
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="fa-regular fa-credit-card fa-3x mb-3"></i>
                    <h6 class="fw-bold text-dark">Belum Ada Bukti Pembayaran DP</h6>
                    <p class="small mb-0">Pelanggan belum mengunggah bukti pembayaran DP untuk reservasi ini. Reservasi baru dapat dikonfirmasi setelah DP diverifikasi.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
