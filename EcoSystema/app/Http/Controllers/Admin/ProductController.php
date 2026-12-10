<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ProductsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerateProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    // Menampilkan daftar produk marketplace untuk dimoderasi admin
    public function index(Request $request): View
    {
        $allowedSorts = ['created_at', 'price', 'stock', 'name'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $products = Product::with(['seller', 'primaryImage'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->orderBy($sort, $dir)
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    // Menyetujui atau menolak produk (otomatis sold_out jika stok habis)
    public function moderate(ModerateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        $product->update([
            'status' => $data['status'] === 'active' && $product->stock <= 0 ? 'sold_out' : $data['status'],
            'rejection_reason' => $data['status'] === 'rejected' ? $data['rejection_reason'] : null,
            'verified_by' => Auth::id(),
        ]);

        return back()->with('success', 'Moderasi produk "' . $product->name . '" berhasil disimpan.');
    }

    // Mengunduh daftar produk marketplace dalam format Excel
    public function export(Request $request)
    {
        return Excel::download(
            new ProductsExport($request->only(['status', 'category', 'search'])),
            'ecosystema-produk-' . now()->format('Ymd') . '.xlsx'
        );
    }
}
