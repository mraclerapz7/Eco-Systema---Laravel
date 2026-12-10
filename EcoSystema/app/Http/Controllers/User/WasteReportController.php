<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreWasteReportRequest;
use App\Models\WasteCategory;
use App\Models\WasteCollectionPoint;
use App\Models\WasteReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WasteReportController extends Controller
{
    // Menampilkan peta Eco Map berisi titik pengumpulan dan laporan sampah yang terlihat
    public function map(Request $request): View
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

        return view('user.eco-map', compact('points', 'reports', 'categories', 'search', 'categoryId'));
    }

    // Menampilkan daftar laporan sampah yang dibuat oleh user
    public function index(Request $request): View
    {
        $allowedSorts = ['created_at', 'title', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $reports = WasteReport::with(['category', 'assignedStaff'])
            ->where('user_id', Auth::id())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', '%' . $request->search . '%'))
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        return view('user.reports.index', compact('reports'));
    }

    // Menampilkan form buat laporan penumpukan sampah baru
    public function create(): View
    {
        $categories = WasteCategory::active()->get();

        return view('user.reports.create', compact('categories'));
    }

    // Menyimpan laporan penumpukan sampah beserta foto bukti dengan status awal pending
    public function store(StoreWasteReportRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        WasteReport::create([
            'user_id' => Auth::id(),
            'waste_category_id' => $data['waste_category_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'address' => $data['address'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'photo' => $photoPath,
            'status' => 'pending',
        ]);

        return redirect()->route('user.reports.index')->with('success', 'Laporan penumpukan sampah berhasil dikirim.');
    }
}
