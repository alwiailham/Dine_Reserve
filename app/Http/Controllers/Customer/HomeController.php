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
    public function index(): View
    {
        $setting = RestaurantSetting::current();
        $featuredMenus = Menu::query()
            ->with('category')
            ->available()
            ->featured()
            ->take(4)
            ->get();

        if ($featuredMenus->isEmpty()) {
            $featuredMenus = Menu::query()
                ->with('category')
                ->available()
                ->latest()
                ->take(4)
                ->get();
        }

        $activeTableCount = DiningTable::availableForBooking()->count();

        return view('customer.home', compact('setting', 'featuredMenus', 'activeTableCount'));
    }

    public function about(): View
    {
        $setting = RestaurantSetting::current();
        $activeTableCount = DiningTable::availableForBooking()->count();
        $totalMenuCount = Menu::available()->count();

        return view('customer.about', compact('setting', 'activeTableCount', 'totalMenuCount'));
    }

    public function contact(): View
    {
        $setting = RestaurantSetting::current();

        return view('customer.contact', compact('setting'));
    }
}
