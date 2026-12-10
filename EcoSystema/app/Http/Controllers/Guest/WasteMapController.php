<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\WasteCategory;
use App\Models\WasteCollectionPoint;
use App\Models\WasteReport;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WasteMapController extends Controller
{
    // Menampilkan peta titik pengumpulan dan laporan sampah publik dengan filter
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $categoryId = $request->integer('category');

        $points = WasteCollectionPoint::active()
            ->when($search, fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$search}%")->orWhere('address', 'like', "%{$search}%")))
            ->get();

        $reports = WasteReport::with('category')
            ->mapVisible()
            ->when($search, fn ($q) => $q->where(fn ($sub) => $sub->where('title', 'like', "%{$search}%")->orWhere('address', 'like', "%{$search}%")))
            ->when($categoryId, fn ($q) => $q->where('waste_category_id', $categoryId))
            ->get();

        $categories = WasteCategory::active()->get();

        return view('guest.waste-map', compact('points', 'reports', 'categories', 'search', 'categoryId'));
    }
}
