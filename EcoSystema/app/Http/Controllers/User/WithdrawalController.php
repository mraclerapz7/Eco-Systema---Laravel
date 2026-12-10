<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreWithdrawalRequest;
use App\Models\EcoWallet;
use App\Models\WithdrawalRequest;
use App\Services\SettingService;
use App\Services\WithdrawalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function __construct(
        protected WithdrawalService $service,
        protected SettingService $settings
    ) {}

    // Menampilkan riwayat pengajuan penarikan saldo dan info minimal withdraw
    public function index(Request $request): View
    {
        $wallet = EcoWallet::firstOrCreate(['user_id' => Auth::id()], ['eco_coins' => 0, 'balance' => 0]);

        $allowedSorts = ['created_at', 'amount', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $withdrawals = WithdrawalRequest::where('user_id', Auth::id())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where('account_number', 'like', '%' . $request->search . '%'))
            ->orderBy($sort, $dir)
            ->paginate(12)
            ->withQueryString();

        $minWithdraw = $this->settings->getMinWithdraw();

        return view('user.withdrawals.index', compact('wallet', 'withdrawals', 'minWithdraw'));
    }

    // Menampilkan form pengajuan penarikan saldo baru
    public function create(): View
    {
        $wallet = EcoWallet::firstOrCreate(['user_id' => Auth::id()], ['eco_coins' => 0, 'balance' => 0]);
        $minWithdraw = $this->settings->getMinWithdraw();

        return view('user.withdrawals.create', compact('wallet', 'minWithdraw'));
    }

    // Mengajukan penarikan saldo dan menahan nominalnya melalui WithdrawalService
    public function store(StoreWithdrawalRequest $request): RedirectResponse
    {
        $this->service->requestWithdrawal(Auth::user(), $request->validated());

        return redirect()->route('user.withdrawals.index')
            ->with('success', 'Permintaan withdraw berhasil diajukan dan saldo telah ditahan.');
    }
}
