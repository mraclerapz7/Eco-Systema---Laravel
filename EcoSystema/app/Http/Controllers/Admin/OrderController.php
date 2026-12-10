<?php

namespace App\Http\Controllers\Admin;

use App\Exports\OrdersExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class OrderController extends Controller
{
    public function __construct(protected OrderService $service) {}

    // Menampilkan daftar pesanan marketplace dengan filter status dan kode pesanan
    public function index(Request $request): View
    {
        $allowedSorts = ['created_at', 'total_price', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $orders = Order::with(['buyer', 'product.seller'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where('order_code', 'like', '%' . $request->search . '%'))
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    // Memperbarui status pesanan dan catatan pengiriman
    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $data = $request->validated();
        $this->service->updateStatusByAdmin($order, $data['status'], $data['tracking_note'] ?? null);

        return back()->with('success', 'Status pesanan #' . $order->order_code . ' berhasil diperbarui.');
    }

    // Mengunduh laporan transaksi pesanan dalam format Excel
    public function export(Request $request)
    {
        return Excel::download(
            new OrdersExport($request->only(['status', 'search'])),
            'ecosystema-transaksi-' . now()->format('Ymd') . '.xlsx'
        );
    }

    // Mengunduh laporan transaksi pesanan dalam format PDF
    public function pdf(Request $request)
    {
        $orders = Order::with(['buyer', 'product'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        $totalSales = (float) $orders->where('status', '!=', 'cancelled')->sum('total_price');

        $pdf = Pdf::loadView('exports.pdf.orders', compact('orders', 'totalSales'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('ecosystema-laporan-transaksi-' . now()->format('Ymd') . '.pdf');
    }
}
