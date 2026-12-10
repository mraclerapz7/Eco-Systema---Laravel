{{-- Halaman detail progres setoran sampah, opsi batal, dan unduh bukti PDF --}}
@extends('layouts.user')

@section('title', 'Detail Setoran #' . $submission->code . ' — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Detail Setoran"
    :title="'Kode #' . $submission->code"
    subtitle="Pantau progres penerimaan fisik, penimbangan Staff, dan verifikasi Admin.">
    <x-slot:actions>
        <a href="{{ route('user.submissions.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        @if($submission->status === 'approved')
            <a href="{{ route('user.submissions.receipt', $submission) }}" class="btn btn-sm btn-gradient rounded-pill px-3">
                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh Bukti PDF
            </a>
        @endif
        @if($submission->status === 'pending')
            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#cancelSubModal">
                <i class="bi bi-x-circle me-1"></i> Batalkan Setoran
            </button>
        @endif
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Informasi Setoran</h2>
                <x-status-badge :status="$submission->status" />
            </div>
            <div class="card-body p-3">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="small text-muted">Titik Pengumpulan</div>
                        <div class="fw-bold">{{ $submission->collectionPoint?->name }}</div>
                        <small class="text-muted">{{ $submission->collectionPoint?->address }}</small>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-muted">Kategori Sampah</div>
                        <div class="fw-bold">{{ $submission->category?->name }}</div>
                        <small class="text-success">{{ number_format($submission->coins_rate_snapshot ?? $submission->category?->coins_per_kg ?? 0, 0, ',', '.') }} Coins/kg</small>
                    </div>
                    <div class="col-sm-4">
                        <div class="small text-muted">Estimasi Berat</div>
                        <div class="fs-5 fw-bold mb-0">{{ number_format($submission->estimated_weight, 2, ',', '.') }} kg</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="small text-muted">Berat Aktual (Staff)</div>
                        <div class="fs-5 fw-bold text-success mb-0">
                            {{ $submission->actual_weight ? number_format($submission->actual_weight, 2, ',', '.') . ' kg' : '-' }}
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="small text-muted">Eco Coins Diterima</div>
                        <div class="fs-5 fw-bold text-success mb-0">{{ number_format($submission->coins_earned, 0, ',', '.') }}</div>
                    </div>
                </div>

                @if($submission->user_notes || $submission->staff_notes || $submission->admin_notes)
                    <hr class="my-4">
                    @if($submission->user_notes)
                        <div class="mb-2"><span class="small fw-bold text-muted">Catatan Anda:</span> <span class="small">{{ $submission->user_notes }}</span></div>
                    @endif
                    @if($submission->staff_notes)
                        <div class="mb-2"><span class="small fw-bold text-muted">Catatan Staff:</span> <span class="small">{{ $submission->staff_notes }}</span></div>
                    @endif
                    @if($submission->admin_notes)
                        <div><span class="small fw-bold text-muted">Catatan Admin:</span> <span class="small">{{ $submission->admin_notes }}</span></div>
                    @endif
                @endif
            </div>
        </div>

        @if($submission->proof_photo)
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h2 class="h6 fw-bold mb-0">Foto Bukti Penimbangan Staff</h2>
                </div>
                <div class="card-body p-3 text-center">
                    <img src="{{ asset('storage/' . $submission->proof_photo) }}" alt="Bukti Setoran" class="img-fluid rounded-3" style="max-height: 360px;">
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Timeline Progres</h2>
            </div>
            <div class="card-body p-3">
                <div class="timeline-status">
                    <div class="timeline-step done">
                        <div class="fw-bold small">Pengajuan Dibuat</div>
                        <div class="small text-muted">{{ $submission->created_at?->format('d M Y, H:i') }}</div>
                    </div>
                    <div class="timeline-step {{ $submission->received_at ? 'done' : '' }}">
                        <div class="fw-bold small">Diterima di Bank Sampah</div>
                        <div class="small text-muted">{{ $submission->received_at ? $submission->received_at->format('d M Y, H:i') : 'Menunggu kedatangan Anda' }}</div>
                    </div>
                    <div class="timeline-step {{ $submission->inspected_at ? ($submission->status === 'rejected' && !$submission->approved_by ? 'rejected' : 'done') : '' }}">
                        <div class="fw-bold small">Pemeriksaan &amp; Penimbangan Staff</div>
                        <div class="small text-muted">
                            @if($submission->inspected_at)
                                {{ $submission->inspected_at->format('d M Y, H:i') }} oleh {{ $submission->inspector?->name }}
                            @else
                                Menunggu pemeriksaan
                            @endif
                        </div>
                    </div>
                    <div class="timeline-step {{ $submission->status === 'approved' ? 'done' : (in_array($submission->status, ['rejected', 'cancelled']) ? 'rejected' : '') }}">
                        <div class="fw-bold small">
                            @if($submission->status === 'approved')
                                Disetujui Admin &amp; Koin Masuk
                            @elseif($submission->status === 'rejected')
                                Ditolak
                            @elseif($submission->status === 'cancelled')
                                Dibatalkan Pengguna
                            @else
                                Persetujuan Final Admin
                            @endif
                        </div>
                        <div class="small text-muted">
                            @if($submission->approved_at)
                                {{ $submission->approved_at->format('d M Y, H:i') }} oleh {{ $submission->approver?->name }}
                            @else
                                Menunggu keputusan akhir
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($submission->status === 'pending')
    <x-modal-confirm
        id="cancelSubModal"
        title="Batalkan Pengajuan Setoran"
        message="Apakah Anda yakin ingin membatalkan setoran #{{ $submission->code }}? Tindakan ini tidak dapat dikembalikan."
        :action="route('user.submissions.cancel', $submission)"
        confirmText="Ya, Batalkan Setoran"
        confirmClass="btn-danger" />
@endif
@endsection
