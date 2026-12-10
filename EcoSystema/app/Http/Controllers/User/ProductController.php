<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreProductRequest;
use App\Http\Requests\User\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProductController extends Controller
{
    // Menampilkan daftar produk aktif di marketplace dengan filter dan sorting
    public function marketplace(Request $request): View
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

        return view('user.marketplace.index', compact('products'));
    }

    // Menampilkan detail produk aktif atau milik penjual itu sendiri
    public function show(Product $product): View
    {
        abort_unless($product->status === 'active' || (int) $product->seller_id === (int) Auth::id(), 404);
        $product->load(['images', 'seller']);

        return view('user.marketplace.show', compact('product'));
    }

    // Menampilkan daftar produk jualan milik user yang sedang login
    public function index(Request $request): View
    {
        $allowedSorts = ['created_at', 'price', 'stock', 'name'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $products = Product::with(['primaryImage', 'orders'])
            ->where('seller_id', Auth::id())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        return view('user.products.index', compact('products'));
    }

    // Menampilkan form tambah produk baru
    public function create(): View
    {
        return view('user.products.create');
    }

    // Menyimpan produk baru beserta gambar-gambarnya dengan status awal pending
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $product = Product::create([
            'seller_id' => Auth::id(),
            'name' => $data['name'],
            'category' => $data['category'],
            'description' => $data['description'],
            'price' => $data['price'],
            'item_condition' => $data['item_condition'],
            'stock' => $data['stock'],
            'status' => 'pending',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'storage/' . $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('user.products.index')
            ->with('success', 'Produk berhasil ditambahkan dan menunggu verifikasi Admin.');
    }

    // Menampilkan form edit produk milik user
    public function edit(Product $product): View
    {
        $this->authorize('update', $product);
        $product->load('images');

        return view('user.products.edit', compact('product'));
    }

    // Memperbarui data produk dan menambahkan gambar baru jika ada
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);
        $data = $request->validated();

        $product->update([
            'name' => $data['name'],
            'category' => $data['category'],
            'description' => $data['description'],
            'price' => $data['price'],
            'item_condition' => $data['item_condition'],
            'stock' => $data['stock'],
        ]);

        if ($request->hasFile('images')) {
            $nextSort = (int) $product->images()->max('sort_order') + 1;
            $hasPrimary = $product->images()->where('is_primary', true)->exists();
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'storage/' . $path,
                    'is_primary' => ! $hasPrimary && $index === 0,
                    'sort_order' => $nextSort + $index,
                ]);
            }
        }

        return redirect()->route('user.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk milik user
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);
        $product->delete();

        return redirect()->route('user.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
