<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\WasteCollectionPoint;
use App\Models\WasteReport;
use App\Models\WasteSubmission;
use App\Models\WithdrawalRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Menampilkan ringkasan statistik, antrean verifikasi, dan grafik dashboard admin
    public function index(): View
    {
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'staff' => User::where('role', 'staff')->count(),
            'total_kg' => (float) WasteSubmission::approved()->sum('actual_weight'),
            'total_transactions' => Order::where('status', '!=', 'cancelled')->count(),
            'total_reports' => WasteReport::count(),
            'pending_verifications' => WasteSubmission::inspected()->count(),
        ];

        $attention = [
            'submissions' => WasteSubmission::inspected()->count(),
            'withdrawals' => WithdrawalRequest::pending()->count(),
            'products' => Product::pending()->count(),
            'reports' => WasteReport::pending()->count(),
        ];

        $recentSubmissions = WasteSubmission::with(['user', 'category', 'collectionPoint'])
            ->latest()
            ->take(5)
            ->get();

        $topPoints = WasteCollectionPoint::withSum(
            ['submissions as total_kg' => fn ($q) => $q->where('status', 'approved')],
            'actual_weight'
        )->orderByDesc('total_kg')->take(5)->get();

        // Grafik total berat sampah per bulan (6 bulan terakhir)
        $monthlyLabels = [];
        $monthlyKg = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $monthlyLabels[] = $m->translatedFormat('M Y');
            $monthlyKg[] = (float) WasteSubmission::approved()
                ->whereYear('approved_at', $m->year)
                ->whereMonth('approved_at', $m->month)
                ->sum('actual_weight');
        }

        // Grafik distribusi berat per kategori sampah
        $byCategory = WasteSubmission::with('category')
            ->selectRaw('waste_category_id, COALESCE(SUM(actual_weight), 0) as total_kg')
            ->approved()
            ->groupBy('waste_category_id')
            ->get();
        $catLabels = $byCategory->map(fn ($r) => $r->category?->name ?? '-')->values();
        $catData = $byCategory->map(fn ($r) => (float) $r->total_kg)->values();

        // Grafik aktivitas jumlah setoran 7 hari terakhir
        $weeklyLabels = [];
        $weeklyCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $weeklyLabels[] = $day->translatedFormat('D');
            $weeklyCounts[] = WasteSubmission::whereDate('created_at', $day->toDateString())->count();
        }   

        return view('admin.dashboard', compact(
            'stats',
            'attention',
            'recentSubmissions',
            'topPoints',
            'monthlyLabels',
            'monthlyKg',
            'catLabels',
            'catData',
            'weeklyLabels',
            'weeklyCounts'
        ));
    }
}
