<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controller autentikasi khusus Admin (terpisah dari halaman login pelanggan).
 */
class AdminAuthController extends Controller
{
    /**
     * Menampilkan formulir login admin.
     * Jika pengguna sudah login, arahkan sesuai perannya.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('customer.reservations.index');
        }

        return view('auth.admin-login');
    }

    /**
     * Memproses login admin dan memverifikasi bahwa role pengguna adalah 'admin'.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validasi input email dan password
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cek kecocokan email dan password
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password admin tidak valid.']);
        }

        // Regenerasi ID session demi keamanan
        $request->session()->regenerate();

        // Tolak dan logout otomatis jika akun yang login bukan admin
        if (! Auth::user()->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun ini tidak memiliki hak akses sebagai administrator.']);
        }

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Berhasil login ke Panel Admin DineReserve.');
    }

    /**
     * Logout admin dan menghapus session aktif.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Anda telah keluar dari Panel Admin.');
    }
}
