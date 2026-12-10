<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreOrderRequest;
use App\Models\EcoWallet;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(protected OrderService $service) {}

    // Menampilkan daftar riwayat pesanan pembelian produk milik user
    public function index(Request $request): View
    {
        $allowedSorts = ['created_at', 'total_price', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $orders = Order::with(['product.primaryImage', 'product.seller'])
            ->where('buyer_id', Auth::id())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where('order_code', 'like', '%' . $request->search . '%'))
            ->orderBy($sort, $dir)
            ->paginate(12)
            ->withQueryString();

        return view('user.orders.index', compact('orders'));
    }

    // Menampilkan halaman checkout pembelian produk aktif
    public function create(Product $product): View
    {
        abort_unless($product->status === 'active' && $product->stock > 0, 404);
        $product->load(['primaryImage', 'seller']);
        $wallet = EcoWallet::firstOrCreate(['user_id' => Auth::id()], ['eco_coins' => 0, 'balance' => 0]);

        return view('user.orders.create', compact('product', 'wallet'));
    }

    // Memproses pembuatan pesanan baru melalui OrderService
    public function store(StoreOrderRequest $request, Product $product): RedirectResponse
    {
        $order = $this->service->placeOrder(Auth::user(), $product, $request->validated());

        return redirect()->route('user.orders.index')
            ->with('success', 'Pesanan #' . $order->order_code . ' berhasil dibuat!');
    }
}
