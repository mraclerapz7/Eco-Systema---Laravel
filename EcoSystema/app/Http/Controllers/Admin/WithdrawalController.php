<?php

namespace App\Http\Controllers\Admin;

use App\Exports\WithdrawalsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProcessWithdrawalRequest;
use App\Models\WithdrawalRequest;
use App\Services\WithdrawalService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class WithdrawalController extends Controller
{
    public function __construct(protected WithdrawalService $service) {}

    // Menampilkan daftar pengajuan penarikan saldo dan ringkasan nominal per status
    public function index(Request $request): View
    {
        $allowedSorts = ['created_at', 'amount', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $withdrawals = WithdrawalRequest::with(['user', 'processor'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->search;
                $q->where(fn ($sub) => $sub->where('account_name', 'like', "%{$term}%")
                    ->orWhere('account_number', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%")));
            })
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'pending' => (float) WithdrawalRequest::where('status', 'pending')->sum('amount'),
            'approved' => (float) WithdrawalRequest::where('status', 'approved')->sum('amount'),
            'paid' => (float) WithdrawalRequest::where('status', 'paid')->sum('amount'),
        ];

        return view('admin.withdrawals.index', compact('withdrawals', 'summary'));
    }

    // Memproses persetujuan atau penolakan pengajuan withdraw oleh admin
    public function process(ProcessWithdrawalRequest $request, WithdrawalRequest $withdrawal): RedirectResponse
    {
        Gate::authorize('process-withdrawal');
        $this->service->processByAdmin(
            $withdrawal,
            Auth::user(),
            $request->validated('status'),
            $request->validated('admin_notes')
        );

        return back()->with('success', 'Permintaan withdraw #' . $withdrawal->id . ' berhasil diperbarui.');
    }

    // Mengunduh data pengajuan withdraw dalam format Excel
    public function export(Request $request)
    {
        return Excel::download(
            new WithdrawalsExport($request->only(['status', 'search'])),
            'ecosystema-withdraw-' . now()->format('Ymd') . '.xlsx'
        );
    }

    // Mengunduh laporan pengajuan withdraw dalam format PDF
    public function pdf(Request $request)
    {
        $withdrawals = WithdrawalRequest::with('user')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        $totalAmount = (float) $withdrawals->sum('amount');

        $pdf = Pdf::loadView('exports.pdf.withdrawals', compact('withdrawals', 'totalAmount'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('ecosystema-laporan-withdraw-' . now()->format('Ymd') . '.pdf');
    }
}
