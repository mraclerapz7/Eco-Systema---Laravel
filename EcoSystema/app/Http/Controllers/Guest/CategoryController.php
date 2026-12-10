<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\WasteCategory;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // Menampilkan daftar kategori sampah aktif diurutkan dari koin tertinggi
    public function index(): View
    {
        $categories = WasteCategory::active()->orderByDesc('coins_per_kg')->get();

        return view('guest.categories', compact('categories'));
    }
}
