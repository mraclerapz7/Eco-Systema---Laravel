<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    // Menampilkan katalog produk aktif untuk pengunjung dengan filter dan sorting
    public function index(Request $request): View
    {
        $sortMap = [
            'newest' => ['created_at', 'desc'],
            'price_asc' => ['price', 'asc'],
            'price_desc' => ['price', 'desc'],
        ];
        $sortKey = $request->input('sort', 'newest');
        [$sortCol, $sortDir] = $sortMap[$sortKey] ?? ['created_at', 'desc'];

        $products = Product::with(['primaryImage', 'seller'])
            ->active()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('condition'), fn ($q) => $q->where('item_condition', $request->condition))
            ->when($request->filled('min_price'), fn ($q) => $q->where('price', '>=', $request->min_price))
            ->when($request->filled('max_price'), fn ($q) => $q->where('price', '<=', $request->max_price))
            ->orderBy($sortCol, $sortDir)
            ->paginate(12)
            ->withQueryString();

        return view('guest.marketplace', compact('products'));
    }

    // Menampilkan detail produk aktif untuk pengunjung
    public function show(Product $product): View
    {
        abort_unless($product->status === 'active', 404);
        $product->load(['images', 'seller']);

        return view('guest.marketplace-show', compact('product'));
    }
}
