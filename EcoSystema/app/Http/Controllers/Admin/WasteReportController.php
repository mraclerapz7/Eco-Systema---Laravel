<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateWasteReportRequest;
use App\Models\User;
use App\Models\WasteReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WasteReportController extends Controller
{
    // Menampilkan daftar laporan penumpukan sampah dari pengguna
    public function index(Request $request): View
    {
        $allowedSorts = ['created_at', 'title', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $reports = WasteReport::with(['user', 'category', 'assignedStaff'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where('title', 'like', '%' . $request->search . '%'))
            ->orderBy($sort, $dir)
            ->paginate(12)
            ->withQueryString();

        $staffList = User::where('role', 'staff')->active()->get();

        return view('admin.reports.index', compact('reports', 'staffList'));
    }

    // Menampilkan detail laporan sampah beserta opsi penugasan staff
    public function show(WasteReport $report): View
    {
        $report->load(['user', 'category', 'assignedStaff', 'verifier']);
        $staffList = User::where('role', 'staff')->active()->get();

        return view('admin.reports.show', compact('report', 'staffList'));
    }

    // Memperbarui status laporan, penugasan staff, dan catatan admin
    public function update(UpdateWasteReportRequest $request, WasteReport $report): RedirectResponse
    {
        $data = $request->validated();

        $report->update([
            'status' => $data['status'],
            'assigned_staff_id' => $data['assigned_staff_id'] ?? $report->assigned_staff_id,
            'admin_notes' => $data['admin_notes'] ?? $report->admin_notes,
            'verified_by' => Auth::id(),
            'resolved_at' => $data['status'] === 'resolved' ? now() : $report->resolved_at,
        ]);

        return back()->with('success', 'Laporan sampah berhasil diperbarui.');
    }
}
