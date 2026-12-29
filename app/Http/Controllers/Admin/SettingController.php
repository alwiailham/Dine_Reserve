<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Controller Pengaturan Restoran (profil, jam operasional, durasi, DP, rekening/QRIS, kebijakan).
 */
class SettingController extends Controller
{
    /**
     * Menampilkan formulir pengaturan restoran saat ini.
     */
    public function edit(): View
    {
        $setting = RestaurantSetting::current();

        return view('admin.settings.edit', compact('setting'));
    }

    /**
     * Memvalidasi dan menyimpan pembaruan pengaturan restoran termasuk gambar QRIS.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'restaurant_name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i', 'after:opening_time'],
            'reservation_duration_minutes' => ['required', 'integer', 'min:30', 'max:360'],
            'dp_amount' => ['required', 'numeric', 'min:0'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_number' => ['nullable', 'string', 'max:50'],
            'bank_account_holder' => ['nullable', 'string', 'max:150'],
            'qris_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cancellation_hours_before' => ['required', 'integer', 'min:0', 'max:72'],
            'cancellation_policy' => ['nullable', 'string', 'max:1000'],
            'maps_url' => ['nullable', 'url', 'max:255'],
        ], [
            'restaurant_name.required' => 'Nama restoran wajib diisi.',
            'closing_time.after' => 'Jam tutup harus lebih lambat dari jam buka.',
            'dp_amount.min' => 'Nominal DP tidak boleh negatif.',
            'qris_image.mimes' => 'Gambar QRIS harus berformat JPG, JPEG, PNG, atau WEBP.',
            'maps_url.url' => 'Tautan Google Maps harus berupa URL yang valid.',
        ]);

        // Ambil baris pengaturan tunggal atau buat baru jika tabel masih kosong
        $setting = RestaurantSetting::query()->first() ?? new RestaurantSetting();

        // Tambahkan detik (:00) agar sesuai format kolom TIME di database MySQL/SQLite
        $validated['opening_time'] .= ':00';
        $validated['closing_time'] .= ':00';

        // Jika admin mengunggah gambar QRIS baru, hapus file QRIS lama terlebih dahulu
        if ($request->hasFile('qris_image')) {
            if ($setting->qris_image) {
                Storage::disk('public')->delete($setting->qris_image);
            }
            $validated['qris_image'] = $request->file('qris_image')->store('settings', 'public');
        }

        $setting->fill($validated);
        $setting->save();

        return back()->with('success', 'Pengaturan restoran berhasil disimpan.');
    }
}
