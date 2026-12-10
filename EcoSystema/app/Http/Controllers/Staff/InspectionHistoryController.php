<?php

namespace App\Http\Controllers\Staff;

use App\Exports\SubmissionsExport;
use App\Http\Controllers\Controller;
use App\Models\WasteSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class InspectionHistoryController extends Controller
{
    // Menampilkan riwayat inspeksi yang dilakukan staff beserta metrik tingkat persetujuan
    public function index(Request $request): View
    {
        $staff = Auth::user();

        $allowedSorts = ['inspected_at', 'actual_weight', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'inspected_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $base = WasteSubmission::where('inspected_by', $staff->id);
        $totalCount = (clone $base)->count();
        $approvedCount = (clone $base)->where('status', 'approved')->count();
        $totalKg = (float) (clone $base)->sum('actual_weight');
        $approvalRate = $totalCount > 0 ? round(($approvedCount / $totalCount) * 100, 1) : 0;

        $inspections = WasteSubmission::with(['user', 'category', 'collectionPoint'])
            ->where('inspected_by', $staff->id)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where('code', 'like', '%' . $request->search . '%'))
            ->orderBy($sort, $dir)
            ->paginate(12)
            ->withQueryString();

        return view('staff.history', compact('inspections', 'totalCount', 'totalKg', 'approvalRate'));
    }

    // Mengunduh riwayat pemeriksaan milik staff yang sedang login dalam format Excel
    public function export(Request $request)
    {
        $filters = [
            'inspected_by' => Auth::id(),
            'status' => $request->input('status'),
            'search' => $request->input('search'),
        ];

        return Excel::download(
            new SubmissionsExport($filters),
            'ecosystema-riwayat-staff-' . now()->format('Ymd') . '.xlsx'
        );
    }
}
