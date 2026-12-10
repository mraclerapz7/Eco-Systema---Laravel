<?php

namespace App\Http\Controllers\User;

use App\Exports\WalletTransactionsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\ConvertCoinsRequest;
use App\Models\EcoWallet;
use App\Services\SettingService;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService,
        protected SettingService $settings
    ) {}

    // Menampilkan saldo Eco Coins, saldo IDR, kurs konversi, dan riwayat mutasi dompet
    public function index(Request $request): View
    {
        $user = Auth::user();
        $wallet = EcoWallet::firstOrCreate(['user_id' => $user->id], ['eco_coins' => 0, 'balance' => 0]);

        $allowedSorts = ['created_at', 'coins_amount', 'balance_amount'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $transactions = $wallet->transactions()
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('search'), fn ($q) => $q->where('description', 'like', '%' . $request->search . '%'))
            ->reorder($sort, $dir)
            ->paginate(12)
            ->withQueryString();

        $coinRate = $this->settings->getCoinRate();
        $minWithdraw = $this->settings->getMinWithdraw();

        return view('user.wallet', compact('wallet', 'transactions', 'coinRate', 'minWithdraw'));
    }

    // Mengonversi Eco Coins menjadi saldo IDR melalui WalletService
    public function convert(ConvertCoinsRequest $request): RedirectResponse
    {
        $this->walletService->convertCoins(Auth::user(), (float) $request->validated('coins'));

        return back()->with('success', 'Eco Coins berhasil dikonversi ke Saldo IDR!');
    }

    // Mengunduh riwayat transaksi dompet dalam format Excel
    public function export(Request $request)
    {
        $wallet = EcoWallet::where('user_id', Auth::id())->firstOrFail();

        return Excel::download(
            new WalletTransactionsExport($wallet->id, ['type' => $request->input('type')]),
            'ecosystema-wallet-' . now()->format('Ymd') . '.xlsx'
        );
    }
}
