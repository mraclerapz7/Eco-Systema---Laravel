<?php

namespace App\Http\Controllers\User;

use App\Exports\SubmissionsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreSubmissionRequest;
use App\Models\WasteCategory;
use App\Models\WasteCollectionPoint;
use App\Models\WasteSubmission;
use App\Services\SubmissionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class SubmissionController extends Controller
{
    public function __construct(protected SubmissionService $service) {}

    public function index(Request $request): View
    {
        $allowedSorts = ['created_at', 'estimated_weight', 'actual_weight', 'coins_earned'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $submissions = WasteSubmission::with(['category', 'collectionPoint'])
            ->where('user_id', Auth::id())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where('code', 'like', '%' . $request->search . '%'))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->orderBy($sort, $dir)
            ->paginate(12)
            ->withQueryString();

        return view('user.submissions.index', compact('submissions', 'sort', 'dir'));
    }

    public function create(Request $request): View
    {
        $points = WasteCollectionPoint::active()->get();
        $categories = WasteCategory::active()->get();
        $selectedPointId = $request->integer('point');

        return view('user.submissions.create', compact('points', 'categories', 'selectedPointId'));
    }

    public function store(StoreSubmissionRequest $request): RedirectResponse
    {
        $submission = $this->service->createSubmission(Auth::user(), $request->validated());

        return redirect()
            ->route('user.submissions.show', $submission)
            ->with('success', 'Pengajuan setor sampah berhasil dibuat dengan kode #' . $submission->code . '.');
    }

    public function show(WasteSubmission $submission): View
    {
        $this->authorize('view', $submission);
        $submission->load(['category', 'collectionPoint', 'inspector', 'approver']);

        return view('user.submissions.show', compact('submission'));
    }

    public function cancel(WasteSubmission $submission): RedirectResponse
    {
        $this->authorize('cancel', $submission);
        $this->service->cancelByUser($submission);

        return back()->with('success', 'Setoran #' . $submission->code . ' berhasil dibatalkan.');
    }

    public function export(Request $request)
    {
        $filters = [
            'user_id' => Auth::id(),
            'status' => $request->input('status'),
            'search' => $request->input('search'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
        ];

        return Excel::download(
            new SubmissionsExport($filters),
            'ecosystema-setoran-saya-' . now()->format('Ymd') . '.xlsx'
        );
    }

    public function receipt(WasteSubmission $submission)
    {
        $this->authorize('view', $submission);
        abort_unless($submission->status === 'approved', 403, 'Bukti PDF hanya tersedia untuk setoran yang sudah disetujui.');

        $submission->load(['user', 'category', 'collectionPoint', 'inspector', 'approver']);

        $pdf = Pdf::loadView('exports.pdf.submission-receipt', compact('submission'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('ecosystema-bukti-' . $submission->code . '.pdf');
    }
}
