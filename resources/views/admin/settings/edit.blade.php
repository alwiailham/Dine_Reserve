@extends('layouts.admin')

@section('title', 'Pengaturan Restoran')
@section('page-title', 'Pengaturan Restoran')
@section('page-subtitle', 'Profil publik, jam operasional, nominal DP, rekening bank, QRIS, dan aturan pembatalan')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card-dr p-4 h-100">
                <h5 class="fw-bold mb-3">Profil & Kontak Restoran</h5>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Restoran</label>
                    <input type="text" name="restaurant_name" value="{{ old('restaurant_name', $setting->restaurant_name) }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $setting->description) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Lengkap</label>
                    <input type="text" name="address" value="{{ old('address', $setting->address) }}" class="form-control">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email', $setting->email) }}" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tautan Google Maps (Opsional)</label>
                    <input type="url" name="maps_url" value="{{ old('maps_url', $setting->maps_url) }}" class="form-control" placeholder="https://maps.google.com/...">
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-dr p-4 mb-4">
                <h5 class="fw-bold mb-3">Jam Operasional & Aturan Reservasi</h5>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jam Buka</label>
                        <input type="time" name="opening_time" value="{{ old('opening_time', substr($setting->opening_time, 0, 5)) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jam Tutup</label>
                        <input type="time" name="closing_time" value="{{ old('closing_time', substr($setting->closing_time, 0, 5)) }}" class="form-control" required>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Durasi Standar (menit)</label>
                        <input type="number" name="reservation_duration_minutes" value="{{ old('reservation_duration_minutes', $setting->reservation_duration_minutes) }}" min="30" max="360" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Batas Batal Pelanggan (jam)</label>
                        <input type="number" name="cancellation_hours_before" value="{{ old('cancellation_hours_before', $setting->cancellation_hours_before) }}" min="0" max="72" class="form-control" required>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Kebijakan Pembatalan</label>
                    <textarea name="cancellation_policy" rows="2" class="form-control">{{ old('cancellation_policy', $setting->cancellation_policy) }}</textarea>
                </div>
            </div>

            <div class="card-dr p-4">
                <h5 class="fw-bold mb-3">Pengaturan Pembayaran DP</h5>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nominal DP per Reservasi (Rp)</label>
                    <input type="number" name="dp_amount" value="{{ old('dp_amount', (int) $setting->dp_amount) }}" min="0" step="1000" class="form-control" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Nama Bank</label>
                        <input type="text" name="bank_name" value="{{ old('bank_name', $setting->bank_name) }}" class="form-control" placeholder="BCA / Mandiri">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Nomor Rekening</label>
                        <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $setting->bank_account_number) }}" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Pemilik Rekening</label>
                    <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $setting->bank_account_holder) }}" class="form-control">
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Upload Gambar QRIS (Opsional)</label>
                    <input type="file" name="qris_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    @if($setting->qris_image_url)
                        <img src="{{ $setting->qris_image_url }}" alt="QRIS" class="img-thumbnail mt-2" style="max-height: 120px;">
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="submit" class="btn btn-dr-primary btn-lg px-5">
            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Pengaturan
        </button>
    </div>
</form>
@endsection
