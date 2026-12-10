<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffActivityController extends Controller
{
    // Menampilkan statistik kinerja dan riwayat inspeksi oleh staff
    public function index(Request $request): View
    {
        $inspectedToday = WasteSubmission::whereDate('inspected_at', today())->count();
        $waitingInspection = WasteSubmission::whereIn('status', ['pending', 'received'])->count();

        $completedInspections = WasteSubmission::whereNotNull('received_at')
            ->whereNotNull('inspected_at')
            ->get(['received_at', 'inspected_at']);

        $avgMinutes = $completedInspections->count() > 0
            ? round($completedInspections->avg(fn ($s) => $s->received_at->diffInMinutes($s->inspected_at)))
            : 0;

        $activities = WasteSubmission::with(['inspector', 'collectionPoint', 'category', 'user'])
            ->whereNotNull('inspected_by')
            ->when($request->filled('staff_id'), fn ($q) => $q->where('inspected_by', $request->staff_id))
            ->when($request->filled('search'), fn ($q) => $q->where('code', 'like', '%' . $request->search . '%'))
            ->latest('inspected_at')
            ->paginate(15)
            ->withQueryString();

        $staffList = User::where('role', 'staff')
            ->withCount('inspectedSubmissions')
            ->get();

        $chartLabels = $staffList->pluck('name')->values();
        $chartData = $staffList->pluck('inspected_submissions_count')->values();

        return view('admin.staff-activity', compact(
            'inspectedToday',
            'waitingInspection',
            'avgMinutes',
            'activities',
            'staffList',
            'chartLabels',
            'chartData'
        ));
    }
}
