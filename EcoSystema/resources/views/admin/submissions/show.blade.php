{{-- Halaman detail verifikasi setoran (tinjau hasil timbangan Staff dan approve/reject) --}}
@extends('layouts.admin')

@section('title', 'Detail Verifikasi #' . $submission->code . ' — Admin')
@section('breadcrumb', 'Detail Setoran')

@section('content')
<x-page-header
    eyebrow="Audit &amp; Persetujuan"
    :title="'Setoran #' . $submission->code"
    subtitle="Tinjau hasil pemeriksaan Staff dan foto bukti sebelum menyetujui pencairan Eco Coins.">
    <x-slot:actions>
        <a href="{{ route('admin.submissions.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

@php
    $estCoins = $submission->actual_weight ? round((float)$submission->actual_weight * (float)($submission->category?->coins_per_kg ?? 0), 2) : 0;
    $diffPct = ($submission->actual_weight && $submission->estimated_weight > 0)
        ? abs(($submission->actual_weight - $submission->estimated_weight) / $submission->estimated_weight) * 100
        : 0;
@endphp

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Informasi Lengkap</h2>
                <x-status-badge :status="$submission->status" />
            </div>
            <div class="card-body p-3">
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <div class="small text-muted">Penyetor</div>
                        <div class="fw-bold">{{ $submission->user?->name }}</div>
                        <small class="text-muted">{{ $submission->user?->email }}</small>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-muted">Titik Pengumpulan</div>
                        <div class="fw-bold">{{ $submission->collectionPoint?->name }}</div>
                        <small class="text-muted">Staff Pemeriksa: {{ $submission->inspector?->name ?? '-' }}</small>
                    </div>
                    <div class="col-sm-4">
                        <div class="small text-muted">Kategori</div>
                        <div class="fw-bold">{{ $submission->category?->name }}</div>
                        <small class="text-success">{{ number_format($submission->category?->coins_per_kg ?? 0, 0, ',', '.') }} Coins/kg</small>
                    </div>
                    <div class="col-sm-4">
                        <div class="small text-muted">Estimasi User</div>
                        <div class="fs-5 fw-bold mb-0">{{ number_format($submission->estimated_weight, 2, ',', '.') }} kg</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="small text-muted">Berat Aktual (Staff)</div>
                        <div class="fs-5 fw-bold text-success mb-0">{{ $submission->actual_weight ? number_format($submission->actual_weight, 2, ',', '.') . ' kg' : '-' }}</div>
                    </div>
                </div>

                @if($diffPct > 30)
                    <div class="alert alert-warning rounded-3 small">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        <strong>Peringatan Anomali:</strong> Selisih berat aktual vs estimasi sebesar <strong>{{ round($diffPct, 1) }}%</strong> (> 30%). Periksa foto bukti &amp; catatan Staff sebelum menyetujui.
                    </div>
                @endif

                <div class="small mb-2"><strong>Catatan User:</strong> {{ $submission->user_notes ?? '-' }}</div>
                <div class="small mb-2"><strong>Catatan Staff:</strong> {{ $submission->staff_notes ?? '-' }}</div>
                <div class="small"><strong>Catatan Admin:</strong> {{ $submission->admin_notes ?? '-' }}</div>
            </div>
        </div>

        @if($submission->proof_photo)
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h2 class="h6 fw-bold mb-0">Foto Bukti Penimbangan Staff</h2>
                </div>
                <div class="card-body p-3 text-center">
                    <img src="{{ asset('storage/' . $submission->proof_photo) }}" alt="Bukti" class="img-fluid rounded-3" style="max-height: 360px;">
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Keputusan Admin</h2>
            </div>
            <div class="card-body p-3">
                @if($submission->status === 'inspected')
                    <div class="p-3 rounded-4 bg-success-subtle text-center mb-3">
                        <div class="small text-muted mb-1">Eco Coins yang Akan Diterbitkan</div>
                        <div class="h3 fw-bold text-success mb-0">{{ number_format($estCoins, 0, ',', '.') }} Coins</div>
                        <div class="small text-muted mt-1">
                            {{ number_format($submission->actual_weight, 2, ',', '.') }} kg × {{ number_format($submission->category?->coins_per_kg ?? 0, 0, ',', '.') }} Coins/kg
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-gradient rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#adminApproveModal">
                            <i class="bi bi-check2-circle me-1"></i> Setujui &amp; Kirim Eco Coins
                        </button>
                        <button type="button" class="btn btn-outline-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#adminRejectModal">
                            <i class="bi bi-x-circle me-1"></i> Tolak Setoran
                        </button>
                    </div>
                @else
                    <div class="alert alert-light border small mb-0">
                        Keputusan saat ini: <x-status-badge :status="$submission->status" />
                        @if($submission->approved_at)
                            <div class="mt-2 text-muted">Diproses pada {{ $submission->approved_at->format('d M Y, H:i') }} oleh {{ $submission->approver?->name }}.</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if($submission->status === 'inspected')
    <x-modal-confirm
        id="adminApproveModal"
        title="Setujui Setoran &amp; Terbitkan Koin"
        message="Sebanyak {{ number_format($estCoins, 0, ',', '.') }} Eco Coins akan otomatis masuk ke dompet {{ $submission->user?->name }}."
        :action="route('admin.submissions.approve', $submission)"
        confirmText="Ya, Setujui Sekarang"
        confirmClass="btn-success">
        <div>
            <label class="form-label small fw-bold">Catatan Admin (Opsional)</label>
            <textarea name="admin_notes" rows="2" class="form-control" placeholder="Tambahkan catatan verifikasi jika perlu..."></textarea>
        </div>
    </x-modal-confirm>

    <x-modal-confirm
        id="adminRejectModal"
        title="Tolak Setoran Sampah"
        message="Setoran akan berstatus Rejected dan tidak ada koin yang diberikan."
        :action="route('admin.submissions.reject', $submission)"
        confirmText="Tolak Setoran"
        confirmClass="btn-danger">
        <div>
            <label class="form-label small fw-bold">Alasan Penolakan (Wajib)</label>
            <textarea name="admin_notes" rows="3" class="form-control" placeholder="Jelaskan alasan penolakan..." required></textarea>
        </div>
    </x-modal-confirm>
@endif
@endsection
