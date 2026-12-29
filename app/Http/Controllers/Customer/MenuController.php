<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller katalog menu publik (daftar, filter kategori, pencarian, dan detail menu).
 */
class MenuController extends Controller
{
    /**
     * Menampilkan daftar menu dengan filter kategori, pencarian kata kunci, dan pagination.
     */
    public function index(Request $request): View
    {
        // Ambil hanya kategori yang aktif untuk tombol filter
        $categories = Category::active()->orderBy('name')->get();
        // Baca parameter filter dari query string URL
        $selectedCategory = $request->integer('category') ?: null;
        $search = trim((string) $request->query('q', ''));

        // Query menu dari kategori aktif, terapkan filter jika diisi,
        // lalu urutkan agar menu tersedia tampil lebih dulu sebelum yang tidak tersedia
        $menus = Menu::query()
            ->with('category')
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->when($selectedCategory, fn ($q) => $q->where('category_id', $selectedCategory))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CASE WHEN availability = 'available' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('customer.menus.index', compact('categories', 'menus', 'selectedCategory', 'search'));
    }

    /**
     * Menampilkan halaman detail satu menu beserta rekomendasi menu lain dalam kategori sama.
     */
    public function show(Menu $menu): View
    {
        $menu->load('category');

        // Ambil maksimal 3 menu tersedia lain pada kategori yang sama
        $relatedMenus = Menu::query()
            ->where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->available()
            ->take(3)
            ->get();

        return view('customer.menus.show', compact('menu', 'relatedMenus'));
    }
}
