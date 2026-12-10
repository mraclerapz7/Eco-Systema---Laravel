{{-- Template PDF rekap laporan transaksi pesanan marketplace --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Marketplace — Eco Systema</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #1E293B; margin: 18px; }
        .header { border-bottom: 3px solid #166534; padding-bottom: 10px; margin-bottom: 16px; }
        .brand { font-size: 18px; font-weight: bold; color: #166534; }
        .meta { color: #64748B; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #CBD5E1; padding: 6px 8px; text-align: left; }
        th { background: #166534; color: #FFFFFF; }
        .text-right { text-align: right; }
        .total { margin-top: 14px; font-size: 13px; font-weight: bold; text-align: right; color: #166534; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">Eco Systema — Laporan Transaksi Marketplace</div>
        <div class="meta">Dicetak pada {{ now()->format('d M Y H:i') }} WIB • Jumlah Transaksi: {{ $orders->count() }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode Order</th>
                <th>Tanggal</th>
                <th>Pembeli</th>
                <th>Produk</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Total (Rp)</th>
                <th>Metode</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $ord)
                <tr>
                    <td>#{{ $ord->order_code }}</td>
                    <td>{{ $ord->created_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ $ord->buyer?->name }}</td>
                    <td>{{ $ord->product?->name }}</td>
                    <td class="text-right">{{ $ord->quantity }}</td>
                    <td class="text-right">{{ number_format($ord->total_price, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($ord->payment_method) }}</td>
                    <td>{{ strtoupper($ord->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">Total Penjualan Aktif (Non-Cancelled): Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
</body>
</html>
