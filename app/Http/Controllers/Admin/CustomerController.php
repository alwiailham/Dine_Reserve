<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller daftar dan detail pelanggan beserta riwayat reservasinya.
 * Password pelanggan tidak pernah dikirim atau ditampilkan di halaman admin.
 */
class CustomerController extends Controller
{
    /**
     * Menampilkan daftar pelanggan terdaftar dengan fitur pencarian dan jumlah reservasi.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $customers = User::query()
            ->where('role', User::ROLE_CUSTOMER)
            ->withCount('reservations')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }

    /**
     * Menampilkan detail profil satu pelanggan beserta daftar riwayat reservasinya.
     */
    public function show(User $customer): View
    {
        // Cegah akun admin ditampilkan pada halaman detail pelanggan
        if (! $customer->isCustomer()) {
            abort(404);
        }

        $reservations = $customer->reservations()
            ->with(['diningTable', 'latestPayment'])
            ->latest()
            ->paginate(10);

        return view('admin.customers.show', compact('customer', 'reservations'));
    }
}
