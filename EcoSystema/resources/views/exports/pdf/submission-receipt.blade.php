{{-- Template PDF bukti tanda terima setoran sampah untuk user --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Setoran #{{ $submission->code }} — Eco Systema</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1E293B; margin: 24px; }
        .header { border-bottom: 3px solid #166534; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 20px; font-weight: bold; color: #166534; }
        .sub { color: #64748B; font-size: 11px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; background: #DCFCE7; color: #166534; font-weight: bold; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #E2E8F0; padding: 8px 10px; text-align: left; }
        th { background: #F8FAFC; color: #475569; width: 35%; }
        .highlight-box { background: #ECFDF5; border: 1px solid #10B981; border-radius: 8px; padding: 14px; margin-top: 18px; text-align: center; }
        .footer { margin-top: 28px; font-size: 10px; color: #64748B; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">Eco Systema</div>
        <div class="sub">Sustainable Environment &amp; Circular Economy Platform — Bukti Resmi Setoran Sampah</div>
    </div>

    <div style="margin-bottom: 12px;">
        <strong>Kode Setoran:</strong> #{{ $submission->code }} &nbsp;&nbsp;
        <span class="badge">APPROVED</span>
    </div>

    <table>
        <tr><th>Penyetor</th><td>{{ $submission->user?->name }} ({{ $submission->user?->email }})</td></tr>
        <tr><th>Titik Pengumpulan</th><td>{{ $submission->collectionPoint?->name }} — {{ $submission->collectionPoint?->address }}</td></tr>
        <tr><th>Kategori Sampah</th><td>{{ $submission->category?->name }}</td></tr>
        <tr><th>Estimasi Berat Awal</th><td>{{ number_format($submission->estimated_weight, 2, ',', '.') }} kg</td></tr>
        <tr><th>Berat Aktual (Staff)</th><td><strong>{{ number_format($submission->actual_weight, 2, ',', '.') }} kg</strong></td></tr>
        <tr><th>Tarif Snapshot</th><td>{{ number_format($submission->coins_rate_snapshot ?? 0, 0, ',', '.') }} Eco Coins / kg</td></tr>
        <tr><th>Staff Pemeriksa</th><td>{{ $submission->inspector?->name ?? '-' }} ({{ $submission->inspected_at?->format('d M Y H:i') }})</td></tr>
        <tr><th>Admin Verifikator</th><td>{{ $submission->approver?->name ?? '-' }} ({{ $submission->approved_at?->format('d M Y H:i') }})</td></tr>
        <tr><th>Catatan</th><td>{{ $submission->admin_notes ?? $submission->staff_notes ?? '-' }}</td></tr>
    </table>

    <div class="highlight-box">
        <div style="font-size: 11px; color: #065F46;">Total Eco Coins Diterbitkan</div>
        <div style="font-size: 22px; font-weight: bold; color: #166534;">{{ number_format($submission->coins_earned, 0, ',', '.') }} Eco Coins</div>
    </div>

    <div class="footer">
        Dicetak pada {{ now()->format('d M Y H:i:s') }} WIB — Eco Systema
    </div>
</body>
</html>
