<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\Menu;
use App\Models\RestaurantSetting;
use Illuminate\View\View;

/**
 * Controller halaman publik (Home, About Us, Contact).
 */
class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda dengan profil restoran, menu unggulan, dan jumlah meja aktif.
     */
    public function index(): View
    {
        // Ambil konfigurasi restoran (nama, deskripsi, jam buka, DP, kontak)
        $setting = RestaurantSetting::current();

        // Ambil maksimal 4 menu unggulan yang sedang tersedia (eager load kategori)
        $featuredMenus = Menu::query()
            ->with('category')
            ->available()
            ->featured()
            ->take(4)
            ->get();

        // Cadangan: jika belum ada menu yang ditandai unggulan, tampilkan 4 menu tersedia terbaru
        if ($featuredMenus->isEmpty()) {
            $featuredMenus = Menu::query()
                ->with('category')
                ->available()
                ->latest()
                ->take(4)
                ->get();
        }

        // Hitung jumlah meja yang siap dipesan untuk ditampilkan di hero section
        $activeTableCount = DiningTable::availableForBooking()->count();

        return view('customer.home', compact('setting', 'featuredMenus', 'activeTableCount'));
    }

    /**
     * Menampilkan halaman About Us berisi profil restoran dan ringkasan ketersediaan.
     */
    public function about(): View
    {
        $setting = RestaurantSetting::current();
        $activeTableCount = DiningTable::availableForBooking()->count();
        $totalMenuCount = Menu::available()->count();

        return view('customer.about', compact('setting', 'activeTableCount', 'totalMenuCount'));
    }

    /**
     * Menampilkan halaman Contact berisi alamat, telepon, email, jam operasional, dan info rekening DP.
     */
    public function contact(): View
    {
        $setting = RestaurantSetting::current();

        return view('customer.contact', compact('setting'));
    }
}
