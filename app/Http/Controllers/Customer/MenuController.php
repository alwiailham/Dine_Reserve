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
    public function index(Request $request): View
    {
        $categories = Category::active()->orderBy('name')->get();
        $selectedCategory = $request->integer('category') ?: null;
        $search = trim((string) $request->query('q', ''));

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

    public function show(Menu $menu): View
    {
        $menu->load('category');

        $relatedMenus = Menu::query()
            ->where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->available()
            ->take(3)
            ->get();

        return view('customer.menus.show', compact('menu', 'relatedMenus'));
    }
}
