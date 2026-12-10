<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\WasteSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Menampilkan ringkasan setoran di titik tugas staff dan grafik per kategori
    public function index(): View
    {
        $staff = Auth::user()->load('collectionPoint');
        $pointId = $staff->collection_point_id;

        $basePointQuery = WasteSubmission::query()
            ->when($pointId, fn ($q) => $q->where('collection_point_id', $pointId), fn ($q) => $q->whereRaw('1 = 0'));

        $totalKgHandled = (float) (clone $basePointQuery)->whereNotNull('actual_weight')->sum('actual_weight');
        $pendingInspection = (clone $basePointQuery)->whereIn('status', ['pending', 'received'])->count();
        $completedCount = (clone $basePointQuery)->whereIn('status', ['inspected', 'approved'])->count();
        $todayCount = (clone $basePointQuery)->whereDate('created_at', today())->count();

        $recentSubmissions = (clone $basePointQuery)
            ->with(['user', 'category'])
            ->whereIn('status', ['pending', 'received'])
            ->latest()
            ->take(5)
            ->get();

        $recentInspections = WasteSubmission::with(['user', 'category'])
            ->where('inspected_by', $staff->id)
            ->latest('inspected_at')
            ->take(5)
            ->get();

        // Data grafik total berat sampah (kg) per kategori
        $byCategory = WasteSubmission::with('category')
            ->selectRaw('waste_category_id, COALESCE(SUM(actual_weight), 0) as total_kg')
            ->when($pointId, fn ($q) => $q->where('collection_point_id', $pointId), fn ($q) => $q->whereRaw('1 = 0'))
            ->whereNotNull('actual_weight')
            ->groupBy('waste_category_id')
            ->get();

        $chartLabels = $byCategory->map(fn ($row) => $row->category?->name ?? '-')->values();
        $chartData = $byCategory->map(fn ($row) => (float) $row->total_kg)->values();

        return view('staff.dashboard', compact(
            'staff',
            'totalKgHandled',
            'pendingInspection',
            'completedCount',
            'todayCount',
            'recentSubmissions',
            'recentInspections',
            'chartLabels',
            'chartData'
        ));
    }
}
