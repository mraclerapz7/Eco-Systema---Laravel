<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCollectionPointRequest;
use App\Http\Requests\Admin\UpdateCollectionPointRequest;
use App\Models\WasteCollectionPoint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CollectionPointController extends Controller
{
    // Menampilkan daftar titik pengumpulan dengan filter dan pencarian
    public function index(Request $request): View
    {
        $allowedSorts = ['name', 'is_active', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'name';
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        $points = WasteCollectionPoint::withCount(['staff', 'submissions'])
            ->when($request->filled('search'), fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', '%' . $request->search . '%')->orWhere('address', 'like', '%' . $request->search . '%')))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->status === 'active'))
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        return view('admin.collection-points.index', compact('points'));
    }

    // Menyimpan titik pengumpulan baru dalam status aktif
    public function store(StoreCollectionPointRequest $request): RedirectResponse
    {
        WasteCollectionPoint::create([
            ...$request->validated(),
            'is_active' => true,
        ]);

        return back()->with('success', 'Lokasi pengumpulan baru berhasil ditambahkan.');
    }

    // Memperbarui data titik pengumpulan
    public function update(UpdateCollectionPointRequest $request, WasteCollectionPoint $collectionPoint): RedirectResponse
    {
        $collectionPoint->update($request->validated());

        return back()->with('success', 'Lokasi pengumpulan berhasil diperbarui.');
    }

    // Menonaktifkan lokasi jika sudah punya riwayat/staff, atau menghapus permanen
    public function destroy(WasteCollectionPoint $collectionPoint): RedirectResponse
    {
        if ($collectionPoint->submissions()->exists() || $collectionPoint->staff()->exists()) {
            $collectionPoint->update(['is_active' => false]);

            return back()->with('success', 'Lokasi sudah memiliki riwayat/petugas, sehingga dinonaktifkan.');
        }

        $collectionPoint->delete();

        return back()->with('success', 'Lokasi pengumpulan berhasil dihapus.');
    }
}
