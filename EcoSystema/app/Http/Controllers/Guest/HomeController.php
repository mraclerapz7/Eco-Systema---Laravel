<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteCollectionPoint;
use App\Models\WasteSubmission;
use Illuminate\View\View;

class HomeController extends Controller
{
    // Menampilkan halaman beranda publik dengan kategori, produk terbaru, dan statistik dampak
    public function index(): View
    {
        $categories = WasteCategory::active()->take(7)->get();
        $products = Product::with(['primaryImage', 'seller'])
            ->active()
            ->latest()
            ->take(4)
            ->get();

        $totalWeightKg = (float) WasteSubmission::approved()->sum('actual_weight');
        $totalUsers = User::where('role', 'user')->active()->count();
        $totalPoints = WasteCollectionPoint::active()->count();

        return view('guest.home', compact(
            'categories',
            'products',
            'totalWeightKg',
            'totalUsers',
            'totalPoints'
        ));
    }
}
