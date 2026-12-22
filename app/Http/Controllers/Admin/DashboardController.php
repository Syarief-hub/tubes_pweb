<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik ringkasan katalog
        $totalCategories = Category::count();
        $totalMenus      = Menu::count();
        $availableMenus  = Menu::where('is_available', true)->count();
        $outOfStockMenus = Menu::where('is_available', false)->count();

        // Data pendukung untuk dashboard
        $recentMenus     = Menu::with('category')->latest()->take(10)->get();
        $categories      = Category::withCount('menus')->get();

        return view('admin.dashboard', compact(
            'totalCategories',
            'totalMenus',
            'availableMenus',
            'outOfStockMenus',
            'recentMenus',
            'categories'
        ));
    }
}
