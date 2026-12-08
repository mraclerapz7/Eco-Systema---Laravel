<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\WasteSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InspectionHistoryController extends Controller
{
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
}
