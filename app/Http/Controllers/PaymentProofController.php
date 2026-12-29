<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller untuk menampilkan file bukti pembayaran DP secara aman.
 * File tidak dibuka bebas lewat URL publik, melainkan hanya dapat diakses
 * oleh pemilik reservasi yang bersangkutan atau administrator.
 */
class PaymentProofController extends Controller
{
    /**
     * Menampilkan file bukti pembayaran DP (gambar/PDF) secara inline di browser.
     */
    public function show(Payment $payment): StreamedResponse
    {
        $user = Auth::user();
        // Memastikan relasi reservation sudah dimuat untuk pengecekan kepemilikan
        $payment->loadMissing('reservation');

        // Tolak akses jika pengguna bukan admin dan bukan pemilik reservasi
        if (! $user || (! $user->isAdmin() && $payment->reservation->user_id !== $user->id)) {
            abort(403, 'Anda tidak memiliki izin mengakses bukti pembayaran ini.');
        }

        // Pastikan path file tercatat dan benar-benar ada di disk storage/app/public
        if (! $payment->proof_image || ! Storage::disk('public')->exists($payment->proof_image)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        // Mengirim file dengan header Content-Type yang sesuai agar langsung tampil di browser
        return Storage::disk('public')->response($payment->proof_image);
    }
}
