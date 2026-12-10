{{-- Template PDF rekap laporan setoran sampah dan total berat per kategori --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Setoran Sampah — Eco Systema</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #1E293B; margin: 18px; }
        .header { border-bottom: 3px solid #166534; padding-bottom: 10px; margin-bottom: 16px; }
        .brand { font-size: 18px; font-weight: bold; color: #166534; }
        .meta { color: #64748B; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #CBD5E1; padding: 6px 8px; text-align: left; }
        th { background: #166534; color: #FFFFFF; }
        .text-right { text-align: right; }
        .summary { margin-top: 16px; width: 45%; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">Eco Systema — Laporan Setoran Sampah</div>
        <div class="meta">Dicetak oleh Admin pada {{ now()->format('d M Y H:i') }} WIB • Total Baris: {{ $submissions->count() }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Penyetor</th>
                <th>Titik Pengumpulan</th>
                <th>Kategori</th>
                <th class="text-right">Est. (kg)</th>
                <th class="text-right">Aktual (kg)</th>
                <th class="text-right">Eco Coins</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($submissions as $sub)
                <tr>
                    <td>#{{ $sub->code }}</td>
                    <td>{{ $sub->created_at?->format('d/m/Y') }}</td>
                    <td>{{ $sub->user?->name }}</td>
                    <td>{{ $sub->collectionPoint?->name }}</td>
                    <td>{{ $sub->category?->name }}</td>
                    <td class="text-right">{{ number_format($sub->estimated_weight, 2, ',', '.') }}</td>
                    <td class="text-right">{{ $sub->actual_weight ? number_format($sub->actual_weight, 2, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ number_format($sub->coins_earned, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($sub->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($byCategory->isNotEmpty())
        <table class="summary">
            <thead>
                <tr>
                    <th>Ringkasan Kategori</th>
                    <th class="text-right">Total Berat Aktual (kg)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($byCategory as $catName => $kg)
                    <tr>
                        <td>{{ $catName }}</td>
                        <td class="text-right">{{ number_format($kg, 2, ',', '.') }} kg</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
