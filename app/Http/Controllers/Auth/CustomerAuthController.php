<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Controller autentikasi khusus pelanggan (login, register, logout).
 * Registrasi publik selalu menetapkan role 'customer' demi keamanan.
 */
class CustomerAuthController extends Controller
{
    /**
     * Menampilkan halaman login pelanggan.
     * Jika sudah login, arahkan langsung ke dashboard sesuai role.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('customer.reservations.index');
        }

        return view('auth.customer-login');
    }

    /**
     * Memproses autentikasi login pelanggan.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validasi format email dan keberadaan password sebelum mencoba login
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Ambil nilai checkbox "Ingat saya"
        $remember = $request->boolean('remember');

        // Cocokkan kredensial ke tabel users
        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau password yang Anda masukkan salah.']);
        }

        // Regenerasi ID session untuk mencegah serangan session fixation
        $request->session()->regenerate();

        // Pastikan akun admin tidak masuk melalui halaman login pelanggan
        if (Auth::user()->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun admin silakan login melalui halaman Login Admin.']);
        }

        // Arahkan kembali ke halaman tujuan sebelumnya (jika ada) atau daftar reservasi
        return redirect()->intended(route('customer.reservations.index'))
            ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
    }

    /**
     * Menampilkan halaman formulir registrasi pelanggan baru.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('customer.reservations.index');
        }

        return view('auth.customer-register');
    }

    /**
     * Memproses pendaftaran akun pelanggan baru.
     */
    public function register(Request $request): RedirectResponse
    {
        // Validasi data registrasi termasuk keunikan email dan kekuatan minimal password
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'min:8', 'max:25'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain atau login.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.min' => 'Nomor telepon minimal 8 digit.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Role selalu dikunci ke 'customer' agar tidak bisa dimanipulasi dari form
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_CUSTOMER,
        ]);

        // Langsung login otomatis setelah berhasil registrasi
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.reservations.create')
            ->with('success', 'Registrasi berhasil! Silakan pilih jadwal dan meja untuk reservasi Anda.');
    }

    /**
     * Menghapus sesi login pelanggan dan memperbarui token CSRF.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
