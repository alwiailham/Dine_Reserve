<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller untuk menampilkan file bukti pembayaran DP secara aman.
 * Hanya dapat diakses oleh pemilik reservasi atau admin.
 */
class PaymentProofController extends Controller
{
    public function show(Payment $payment): StreamedResponse
    {
        $user = Auth::user();
        $payment->loadMissing('reservation');

        if (! $user || (! $user->isAdmin() && $payment->reservation->user_id !== $user->id)) {
            abort(403, 'Anda tidak memiliki izin mengakses bukti pembayaran ini.');
        }

        if (! $payment->proof_image || ! Storage::disk('public')->exists($payment->proof_image)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('public')->response($payment->proof_image);
    }
}
