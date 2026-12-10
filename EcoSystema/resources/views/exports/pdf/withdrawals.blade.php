{{-- Template PDF rekap laporan penarikan saldo (withdraw) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Withdraw — Eco Systema</title>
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
        <div class="brand">Eco Systema — Laporan Penarikan Dana (Withdraw)</div>
        <div class="meta">Dicetak pada {{ now()->format('d M Y H:i') }} WIB • Jumlah Pengajuan: {{ $withdrawals->count() }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pengguna</th>
                <th>Metode</th>
                <th>Nama Rekening</th>
                <th>Nomor Tujuan</th>
                <th class="text-right">Nominal (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($withdrawals as $wd)
                <tr>
                    <td>#{{ $wd->id }}</td>
                    <td>{{ $wd->created_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ $wd->user?->name }}</td>
                    <td>{{ $wd->method }}</td>
                    <td>{{ $wd->account_name }}</td>
                    <td>{{ $wd->account_number }}</td>
                    <td class="text-right">{{ number_format($wd->amount, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($wd->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">Total Nominal Withdraw: Rp {{ number_format($totalAmount, 0, ',', '.') }}</div>
</body>
</html>
