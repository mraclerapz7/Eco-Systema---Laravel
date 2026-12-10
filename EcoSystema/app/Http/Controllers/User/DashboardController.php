<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\EcoWallet;
use App\Models\Product;
use App\Models\WasteCollectionPoint;
use App\Models\WasteSubmission;
use App\Services\SettingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Menampilkan ringkasan saldo dompet, setoran terbaru, rekomendasi produk, dan grafik kontribusi
    public function index(SettingService $settings): View
    {
        $user = Auth::user();
        $wallet = EcoWallet::firstOrCreate(['user_id' => $user->id], ['eco_coins' => 0, 'balance' => 0]);

        $totalWeight = (float) WasteSubmission::where('user_id', $user->id)->approved()->sum('actual_weight');
        $recentSubmissions = WasteSubmission::with(['category', 'collectionPoint'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $nearestPoints = WasteCollectionPoint::active()->take(3)->get();
        $recommendedProducts = Product::with(['primaryImage', 'seller'])
            ->active()
            ->where('seller_id', '!=', $user->id)
            ->latest()
            ->take(4)
            ->get();

        // Data grafik kontribusi berat sampah 6 bulan terakhir
        $monthlyLabels = [];
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyLabels[] = $month->translatedFormat('M Y');
            $monthlyData[] = (float) WasteSubmission::where('user_id', $user->id)
                ->approved()
                ->whereYear('approved_at', $month->year)
                ->whereMonth('approved_at', $month->month)
                ->sum('actual_weight');
        }

        $coinRate = $settings->getCoinRate();

        return view('user.dashboard', compact(
            'user',
            'wallet',
            'totalWeight',
            'recentSubmissions',
            'nearestPoints',
            'recommendedProducts',
            'monthlyLabels',
            'monthlyData',
            'coinRate'
        ));
    }
}
