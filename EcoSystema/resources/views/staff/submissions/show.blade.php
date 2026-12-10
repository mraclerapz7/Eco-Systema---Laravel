{{-- Halaman detail pemeriksaan setoran (terima fisik, input timbangan aktual, atau tolak) --}}
@extends('layouts.staff')

@section('title', 'Pemeriksaan Setoran #' . $submission->code . ' — Staff')

@section('content')
<x-page-header
    eyebrow="Pemeriksaan Lapangan"
    :title="'Setoran #' . $submission->code"
    subtitle="Pastikan berat aktual hasil timbangan fisik tercatat akurat sebelum diteruskan ke Admin.">
    <x-slot:actions>
        <a href="{{ route('staff.submissions.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Antrean
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    <!-- Left Column: Info & Timeline -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Data Penyetor &amp; Pengajuan</h2>
                <x-status-badge :status="$submission->status" />
            </div>
            <div class="card-body p-3">
                <div class="mb-3">
                    <div class="small text-muted">Nama Penyetor</div>
                    <div class="fw-bold">{{ $submission->user?->name }}</div>
                    <small class="text-muted">{{ $submission->user?->email }} • {{ $submission->user?->phone ?? '-' }}</small>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <div class="small text-muted">Kategori Awal</div>
                        <div class="fw-bold">{{ $submission->category?->name }}</div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Estimasi User</div>
                        <div class="fw-bold">{{ number_format($submission->estimated_weight, 2, ',', '.') }} kg</div>
                    </div>
                </div>
                @if($submission->user_notes)
                    <div class="p-3 bg-light rounded-3 small">
                        <div class="fw-bold mb-1">Catatan Penyetor:</div>
                        {{ $submission->user_notes }}
                    </div>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Timeline Status</h2>
            </div>
            <div class="card-body p-3">
                <div class="timeline-status">
                    <div class="timeline-step done">
                        <div class="fw-bold small">Pengajuan User</div>
                        <div class="small text-muted">{{ $submission->created_at?->format('d M Y, H:i') }}</div>
                    </div>
                    <div class="timeline-step {{ $submission->received_at ? 'done' : '' }}">
                        <div class="fw-bold small">Diterima di Lokasi</div>
                        <div class="small text-muted">{{ $submission->received_at?->format('d M Y, H:i') ?? 'Belum diterima' }}</div>
                    </div>
                    <div class="timeline-step {{ $submission->inspected_at ? ($submission->status === 'rejected' ? 'rejected' : 'done') : '' }}">
                        <div class="fw-bold small">Pemeriksaan Staff</div>
                        <div class="small text-muted">{{ $submission->inspected_at?->format('d M Y, H:i') ?? 'Menunggu timbang' }}</div>
                    </div>
                    <div class="timeline-step {{ $submission->status === 'approved' ? 'done' : ($submission->status === 'rejected' && $submission->approved_by ? 'rejected' : '') }}">
                        <div class="fw-bold small">Persetujuan Admin</div>
                        <div class="small text-muted">{{ $submission->approved_at?->format('d M Y, H:i') ?? 'Menunggu Admin' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Inspection Form / Actions -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Tindakan Petugas</h2>
            </div>
            <div class="card-body p-3">
                @if($submission->status === 'pending')
                    <div class="p-4 rounded-4 bg-light text-center mb-3">
                        <i class="bi bi-box-arrow-in-down fs-1 text-success d-block mb-2"></i>
                        <h3 class="h5 fw-bold">Konfirmasi Penerimaan Fisik</h3>
                        <p class="small text-muted mb-3">Klik tombol di bawah jika penyetor sudah tiba di titik pengumpulan dan menyerahkan sampah.</p>
                        <form action="{{ route('staff.submissions.receive', $submission) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-gradient rounded-pill px-4 fw-bold">
                                <i class="bi bi-check-lg me-1"></i> Terima Sampah di Lokasi
                            </button>
                        </form>
                    </div>

                    <div class="text-end">
                        <button type="button" class="btn btn-outline-danger rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#staffRejectModal">
                            <i class="bi bi-x-circle me-1"></i> Tolak Setoran
                        </button>
                    </div>

                @elseif($submission->status === 'received')
                    <form action="{{ route('staff.submissions.inspect', $submission) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Koreksi / Konfirmasi Kategori Sampah</label>
                            <select name="waste_category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (int) old('waste_category_id', $submission->waste_category_id) === $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }} ({{ number_format($cat->coins_per_kg, 0, ',', '.') }} Coins/kg)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="actualWeightInput" class="form-label fw-bold small">Berat Aktual Hasil Timbangan (kg)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0.1" max="10000" name="actual_weight" id="actualWeightInput" value="{{ old('actual_weight', $submission->estimated_weight) }}" class="form-control @error('actual_weight') is-invalid @enderror" required>
                                <span class="input-group-text">kg</span>
                            </div>
                            <div class="small text-muted mt-1">
                                Estimasi awal penyetor: <strong>{{ number_format($submission->estimated_weight, 2, ',', '.') }} kg</strong>.
                                <span id="diffPercentBadge" class="fw-semibold ms-1"></span>
                            </div>
                        </div>

                        <div id="weightDiffAlert" class="alert alert-warning rounded-3 small d-none">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            <strong>Selisih > 30%</strong> dari estimasi pengguna! Pastikan berat timbangan akurat dan jelaskan selisih di catatan Staff.
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Foto Bukti Timbangan / Kondisi Sampah (Opsional, maks 2MB)</label>
                            <input type="file" name="proof_photo" accept="image/*" class="form-control @error('proof_photo') is-invalid @enderror">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Catatan Pemeriksaan Staff</label>
                            <textarea name="staff_notes" rows="3" class="form-control" placeholder="Contoh: Kondisi bersih dan kering, sesuai kategori plastik PET.">{{ old('staff_notes') }}</textarea>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <button type="button" class="btn btn-outline-danger rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#staffRejectModal">
                                <i class="bi bi-x-circle me-1"></i> Tolak
                            </button>
                            <button type="submit" class="btn btn-gradient rounded-pill px-5 fw-bold">
                                <i class="bi bi-send-check me-1"></i> Simpan Hasil Pemeriksaan
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-3 bg-light rounded-4">
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <div class="small text-muted">Berat Aktual</div>
                                <div class="h4 fw-bold text-success mb-0">{{ $submission->actual_weight ? number_format($submission->actual_weight, 2, ',', '.') . ' kg' : '-' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Eco Coins Diterbitkan</div>
                                <div class="h4 fw-bold text-dark mb-0">{{ number_format($submission->coins_earned, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        @if($submission->staff_notes)
                            <div class="small mb-2"><strong>Catatan Staff:</strong> {{ $submission->staff_notes }}</div>
                        @endif
                        @if($submission->admin_notes)
                            <div class="small mb-2"><strong>Catatan Admin:</strong> {{ $submission->admin_notes }}</div>
                        @endif
                        @if($submission->proof_photo)
                            <img src="{{ asset('storage/' . $submission->proof_photo) }}" alt="Bukti" class="img-fluid rounded-3 mt-2" style="max-height: 280px;">
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if(in_array($submission->status, ['pending', 'received']))
    <x-modal-confirm
        id="staffRejectModal"
        title="Tolak Setoran Sampah"
        message="Masukkan alasan penolakan setoran #{{ $submission->code }} agar diketahui oleh penyetor."
        :action="route('staff.submissions.reject', $submission)"
        confirmText="Ya, Tolak Setoran"
        confirmClass="btn-danger">
        <div class="mb-2">
            <label class="form-label small fw-bold">Alasan Penolakan (Wajib)</label>
            <textarea name="staff_notes" rows="3" class="form-control" placeholder="Misal: Sampah tercampur limbah basah/B3 dan tidak dipilah." required></textarea>
        </div>
    </x-modal-confirm>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('actualWeightInput');
        const diffAlert = document.getElementById('weightDiffAlert');
        const diffBadge = document.getElementById('diffPercentBadge');
        const estimated = {{ (float) $submission->estimated_weight }};

        function checkDiff() {
            if (!input || estimated <= 0) return;
            const actual = parseFloat(input.value) || 0;
            const pct = Math.abs((actual - estimated) / estimated) * 100;
            diffBadge.textContent = `(Selisih: ${pct.toFixed(1)}%)`;
            if (pct > 30) {
                diffAlert.classList.remove('d-none');
                diffBadge.className = 'fw-bold text-danger ms-1';
            } else {
                diffAlert.classList.add('d-none');
                diffBadge.className = 'fw-semibold text-success ms-1';
            }
        }

        input?.addEventListener('input', checkDiff);
        checkDiff();
    });
</script>
@endpush
