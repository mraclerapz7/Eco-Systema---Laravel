<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffRequest;
use App\Http\Requests\Admin\UpdateStaffRequest;
use App\Models\User;
use App\Models\WasteCollectionPoint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StaffController extends Controller
{
    // Menampilkan daftar akun staff beserta lokasi tugasnya
    public function index(Request $request): View
    {
        $staffMembers = User::with('collectionPoint')
            ->withCount('inspectedSubmissions')
            ->where('role', 'staff')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->search;
                $q->where(fn ($sub) => $sub->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $collectionPoints = WasteCollectionPoint::active()->get();

        return view('admin.staff.index', compact('staffMembers', 'collectionPoints'));
    }

    // Menambahkan akun staff baru dengan status aktif
    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'collection_point_id' => $data['collection_point_id'],
            'password' => Hash::make($data['password']),
            'role' => 'staff',
            'status' => 'active',
        ]);

        return back()->with('success', 'Akun Staff berhasil ditambahkan.');
    }

    // Memperbarui data dan penempatan titik pengumpulan staff
    public function update(UpdateStaffRequest $request, User $staff): RedirectResponse
    {
        abort_unless($staff->role === 'staff', 403);
        $staff->update($request->validated());

        return back()->with('success', 'Data Staff ' . $staff->name . ' berhasil diperbarui.');
    }
}
