<?php

namespace App\Http\Controllers\Admin;

use App\Exports\SubmissionsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveSubmissionRequest;
use App\Http\Requests\Admin\RejectAdminSubmissionRequest;
use App\Models\WasteCategory;
use App\Models\WasteCollectionPoint;
use App\Models\WasteSubmission;
use App\Services\SubmissionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class SubmissionVerificationController extends Controller
{
    public function __construct(protected SubmissionService $service) {}

    // Menampilkan daftar setoran sampah dengan filter lengkap dan sorting
    public function index(Request $request): View
    {
        $allowedSorts = ['created_at', 'actual_weight', 'coins_earned', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $submissions = WasteSubmission::with(['user', 'category', 'collectionPoint', 'inspector'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('collection_point_id'), fn ($q) => $q->where('collection_point_id', $request->collection_point_id))
            ->when($request->filled('waste_category_id'), fn ($q) => $q->where('waste_category_id', $request->waste_category_id))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->search;
                $q->where(fn ($sub) => $sub->where('code', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%")));
            })
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        $points = WasteCollectionPoint::all();
        $categories = WasteCategory::all();
        $inspectedCount = WasteSubmission::inspected()->count();

        return view('admin.submissions.index', compact('submissions', 'points', 'categories', 'inspectedCount'));
    }

    // Menampilkan detail setoran beserta informasi pemeriksa dan penyetuju
    public function show(WasteSubmission $submission): View
    {
        $submission->load(['user', 'category', 'collectionPoint', 'inspector', 'approver']);

        return view('admin.submissions.show', compact('submission'));
    }

    // Menyetujui setoran hasil inspeksi staff dan mengirim Eco Coins ke user
    public function approve(ApproveSubmissionRequest $request, WasteSubmission $submission): RedirectResponse
    {
        Gate::authorize('approve-submission');
        $this->service->approveByAdmin($submission, Auth::user(), $request->validated('admin_notes'));

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Setoran #' . $submission->code . ' disetujui dan Eco Coins telah masuk ke dompet pengguna.');
    }

    // Menolak setoran pada tahap verifikasi admin
    public function reject(RejectAdminSubmissionRequest $request, WasteSubmission $submission): RedirectResponse
    {
        Gate::authorize('approve-submission');
        $this->service->rejectByAdmin($submission, Auth::user(), $request->validated('admin_notes'));

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Setoran #' . $submission->code . ' telah ditolak.');
    }

    // Mengunduh data setoran dalam format Excel
    public function export(Request $request)
    {
        return Excel::download(
            new SubmissionsExport($request->only(['status', 'collection_point_id', 'waste_category_id', 'search', 'date_from', 'date_to'])),
            'ecosystema-setoran-' . now()->format('Ymd') . '.xlsx'
        );
    }

    // Mengunduh laporan rekap setoran dan berat per kategori dalam format PDF
    public function pdf(Request $request)
    {
        $submissions = WasteSubmission::with(['user', 'category', 'collectionPoint'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('collection_point_id'), fn ($q) => $q->where('collection_point_id', $request->collection_point_id))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->latest()
            ->get();

        $byCategory = $submissions->groupBy(fn ($s) => $s->category?->name ?? '-')
            ->map(fn ($group) => $group->sum('actual_weight'));

        $pdf = Pdf::loadView('exports.pdf.submissions', compact('submissions', 'byCategory'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('ecosystema-laporan-setoran-' . now()->format('Ymd') . '.pdf');
    }
}
