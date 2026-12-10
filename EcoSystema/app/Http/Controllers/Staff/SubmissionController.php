<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\InspectSubmissionRequest;
use App\Http\Requests\Staff\RejectSubmissionRequest;
use App\Models\WasteCategory;
use App\Models\WasteSubmission;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function __construct(protected SubmissionService $service) {}

    // Menampilkan daftar setoran di titik pengumpulan milik staff yang sedang login
    public function index(Request $request): View
    {
        $staff = Auth::user()->load('collectionPoint');
        $pointId = $staff->collection_point_id;

        $allowedSorts = ['created_at', 'estimated_weight', 'actual_weight', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $submissions = WasteSubmission::with(['user', 'category', 'collectionPoint'])
            ->when($pointId, fn ($q) => $q->where('collection_point_id', $pointId), fn ($q) => $q->whereRaw('1 = 0'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->search;
                $q->where(fn ($sub) => $sub->where('code', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%")));
            })
            ->orderBy($sort, $dir)
            ->paginate(12)
            ->withQueryString();

        return view('staff.submissions.index', compact('staff', 'submissions'));
    }

    // Menampilkan detail setoran untuk proses penerimaan atau inspeksi staff
    public function show(WasteSubmission $submission): View
    {
        $this->authorize('view', $submission);
        $submission->load(['user', 'category', 'collectionPoint', 'inspector', 'approver']);
        $categories = WasteCategory::active()->get();

        return view('staff.submissions.show', compact('submission', 'categories'));
    }

    // Menandai setoran telah diterima secara fisik di titik pengumpulan
    public function receive(WasteSubmission $submission): RedirectResponse
    {
        $this->authorize('receive', $submission);
        $this->service->receiveByStaff($submission);

        return back()->with('success', 'Setoran #' . $submission->code . ' ditandai diterima di titik pengumpulan.');
    }

    // Menyimpan hasil penimbangan/inspeksi beserta foto bukti untuk diteruskan ke admin
    public function inspect(InspectSubmissionRequest $request, WasteSubmission $submission): RedirectResponse
    {
        $this->authorize('inspect', $submission);
        $this->service->inspectByStaff(
            $submission,
            Auth::user(),
            $request->validated(),
            $request->file('proof_photo')
        );

        return back()->with('success', 'Hasil pemeriksaan #' . $submission->code . ' tersimpan. Menunggu persetujuan Admin.');
    }

    // Menolak setoran yang tidak memenuhi syarat saat pemeriksaan
    public function reject(RejectSubmissionRequest $request, WasteSubmission $submission): RedirectResponse
    {
        $this->authorize('rejectByStaff', $submission);
        $this->service->rejectByStaff($submission, Auth::user(), $request->validated('staff_notes'));

        return back()->with('success', 'Setoran #' . $submission->code . ' ditolak karena tidak memenuhi syarat.');
    }
}
