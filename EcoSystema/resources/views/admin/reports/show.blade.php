{{-- Halaman detail laporan sampah dan form verifikasi/penugasan petugas --}}
@extends('layouts.admin')

@section('title', 'Detail Laporan Sampah — Admin')
@section('breadcrumb', 'Detail Laporan')

@section('content')
<x-page-header
    eyebrow="Laporan Warga"
    :title="$report->title"
    subtitle="Verifikasi validitas lokasi laporan dan tugaskan Staff bila perlu.">
    <x-slot:actions>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-light text-dark border">{{ $report->category?->name }}</span>
                    <x-status-badge :status="$report->status" />
                </div>
                <p class="text-muted mb-3">{{ $report->description }}</p>
                <div class="small mb-2"><strong>Pelapor:</strong> {{ $report->user?->name }} ({{ $report->user?->email }})</div>
                <div class="small mb-2"><strong>Alamat:</strong> {{ $report->address }}</div>
                <div class="small mb-3"><strong>Koordinat:</strong> {{ $report->latitude }}, {{ $report->longitude }}</div>

                @if($report->photo)
                    <img src="{{ asset('storage/' . $report->photo) }}" alt="Foto Laporan" class="img-fluid rounded-3 mt-2" style="max-height: 280px;">
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-2">
            <div id="adminReportMap" style="height: 250px; width: 100%;"></div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Update Status &amp; Penugasan</h2>
            </div>
            <div class="card-body p-3">
                <form action="{{ route('admin.reports.update', $report) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Status Laporan</label>
                        <select name="status" class="form-select" required>
                            @foreach(['pending' => 'Pending', 'verified' => 'Verified (Tampil di Peta)', 'assigned' => 'Assigned (Petugas Dikirim)', 'resolved' => 'Resolved (Selesai)', 'rejected' => 'Rejected'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('status', $report->status) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tugaskan Staff (Opsional)</label>
                        <select name="assigned_staff_id" class="form-select">
                            <option value="">-- Belum Ditugaskan --</option>
                            @foreach($staffList as $st)
                                <option value="{{ $st->id }}" {{ (int) old('assigned_staff_id', $report->assigned_staff_id) === $st->id ? 'selected' : '' }}>
                                    {{ $st->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Catatan Admin</label>
                        <textarea name="admin_notes" rows="3" class="form-control">{{ old('admin_notes', $report->admin_notes) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-gradient w-100 rounded-pill fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Pembaruan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/map.js'])
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        window.initEcoMap('adminReportMap', [], [{
            id: {{ $report->id }},
            title: @json($report->title),
            address: @json($report->address),
            latitude: {{ $report->latitude }},
            longitude: {{ $report->longitude }},
            category_name: @json($report->category?->name),
        }], {
            lat: {{ $report->latitude }},
            lng: {{ $report->longitude }},
            zoom: 15,
        });
    });
</script>
@endpush
