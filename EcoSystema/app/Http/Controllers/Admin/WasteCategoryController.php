<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreWasteCategoryRequest;
use App\Http\Requests\Admin\UpdateWasteCategoryRequest;
use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WasteCategoryController extends Controller
{
    // Menampilkan daftar kategori sampah dengan filter dan jumlah pemakaian
    public function index(Request $request): View
    {
        $allowedSorts = ['name', 'coins_per_kg', 'is_active'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'name';
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        $categories = WasteCategory::withCount(['submissions', 'reports'])
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->status === 'active'))
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    // Menyimpan kategori sampah baru dengan ikon default jika kosong
    public function store(StoreWasteCategoryRequest $request): RedirectResponse
    {
        WasteCategory::create([
            ...$request->validated(),
            'icon' => $request->validated('icon') ?: 'bi-recycle',
            'is_active' => true,
        ]);

        return back()->with('success', 'Kategori sampah berhasil ditambahkan.');
    }

    // Memperbarui data kategori sampah
    public function update(UpdateWasteCategoryRequest $request, WasteCategory $category): RedirectResponse
    {
        $category->update($request->validated());

        return back()->with('success', 'Kategori sampah berhasil diperbarui.');
    }

    // Menonaktifkan kategori jika sudah pernah dipakai, atau menghapus permanen
    public function destroy(WasteCategory $category): RedirectResponse
    {
        if ($category->submissions()->exists() || $category->reports()->exists()) {
            $category->update(['is_active' => false]);

            return back()->with('success', 'Kategori sudah dipakai dalam riwayat, sehingga dinonaktifkan agar riwayat tetap utuh.');
        }

        $category->delete();

        return back()->with('success', 'Kategori sampah berhasil dihapus permanen.');
    }
}
