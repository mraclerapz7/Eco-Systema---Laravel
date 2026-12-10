{{-- Halaman formulir pengajuan setor sampah baru --}}
@extends('layouts.user')

@section('title', 'Setor Sampah Baru — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Pengajuan Setoran"
    title="Setor Sampah"
    highlight="Terpilah"
    subtitle="Isi formulir di bawah, kemudian antar sampah ke titik pengumpulan pilihan untuk ditimbang oleh Staff.">
    <x-slot:actions>
        <a href="{{ route('user.submissions.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Riwayat Setoran
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3 p-md-4">
                <form action="{{ route('user.submissions.store') }}" method="POST" id="submissionForm">
                    @csrf

                    <!-- Step 1: Collection Point -->
                    <div class="mb-4">
                        <label for="collection_point_id" class="form-label fw-bold">1. Pilih Titik Pengumpulan</label>
                        <select name="collection_point_id" id="collection_point_id" class="form-select @error('collection_point_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Lokasi Bank Sampah --</option>
                            @foreach($points as $point)
                                <option value="{{ $point->id }}" {{ (int) old('collection_point_id', $selectedPointId) === $point->id ? 'selected' : '' }}>
                                    {{ $point->name }} — {{ $point->address }} ({{ $point->operating_hours ?? 'Jam kerja' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Step 2: Category Cards -->
                    <div class="mb-4">
                        <label class="form-label fw-bold d-block mb-2">2. Pilih Kategori Sampah</label>
                        <div class="row g-3">
                            @foreach($categories as $category)
                                <div class="col-sm-6 col-md-4">
                                    <label class="card h-100 border rounded-4 p-3 cursor-pointer category-card" style="cursor:pointer;">
                                        <div class="d-flex align-items-start gap-2">
                                            <input type="radio"
                                                   name="waste_category_id"
                                                   value="{{ $category->id }}"
                                                   data-rate="{{ $category->coins_per_kg }}"
                                                   data-name="{{ $category->name }}"
                                                   class="form-check-input mt-1 category-radio"
                                                   {{ (int) old('waste_category_id') === $category->id ? 'checked' : '' }}
                                                   required>
                                            <div>
                                                <div class="fw-bold small"><i class="bi {{ $category->icon ?: 'bi-recycle' }} text-success me-1"></i>{{ $category->name }}</div>
                                                <div class="small text-success fw-semibold">{{ number_format($category->coins_per_kg, 0, ',', '.') }} Coins/kg</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Step 3: Weight & Notes -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="estimated_weight" class="form-label fw-bold">3. Estimasi Berat (kg)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0.1" max="5000" name="estimated_weight" id="estimated_weight" value="{{ old('estimated_weight') }}" class="form-control @error('estimated_weight') is-invalid @enderror" placeholder="Contoh: 3.5" required>
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="user_notes" class="form-label fw-bold">Catatan Tambahan (Opsional)</label>
                            <input type="text" name="user_notes" id="user_notes" value="{{ old('user_notes') }}" class="form-control" placeholder="Misal: Sudah dicuci dan dipisahkan">
                        </div>
                    </div>

                    <div class="alert alert-info rounded-4 small d-flex align-items-start gap-2 mb-4">
                        <i class="bi bi-info-circle-fill fs-5 mt-1"></i>
                        <div>
                            <strong>Penting:</strong> Estimasi di samping hanyalah perkiraan awal.
                            <strong>Koin diberikan setelah diperiksa Staff dan disetujui Admin</strong> berdasarkan berat aktual hasil timbangan.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gradient rounded-pill px-4 fw-bold">
                        <i class="bi bi-send-check me-2"></i>Kirim Pengajuan Setoran
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body p-3">
                <div class="eyebrow mb-2">Simulasi Reward</div>
                <h2 class="h6 fw-bold mb-2">Perkiraan Eco Coins</h2>
                <div class="p-3 rounded-4 bg-success-subtle text-center mb-3">
                    <div class="small text-muted mb-1">Estimasi Reward</div>
                    <div class="h3 fw-bold text-success mb-0" id="estimatedCoinsPreview">0 Coins</div>
                    <div class="small text-muted mt-1" id="selectedCategoryPreview">Pilih kategori &amp; isi berat</div>
                </div>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-1">Pastikan sampah bersih dan kering agar tidak ditolak petugas.</li>
                    <li class="mb-1">Bawa kode setoran ke lokasi bank sampah pilihan Anda.</li>
                    <li>Anda masih dapat membatalkan pengajuan selama statusnya masih <em>Pending</em>.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const weightInput = document.getElementById('estimated_weight');
        const radios = document.querySelectorAll('.category-radio');
        const coinsPreview = document.getElementById('estimatedCoinsPreview');
        const catPreview = document.getElementById('selectedCategoryPreview');

        function recalc() {
            const selected = document.querySelector('.category-radio:checked');
            const weight = parseFloat(weightInput.value) || 0;
            if (!selected) {
                coinsPreview.textContent = '0 Coins';
                catPreview.textContent = 'Pilih kategori & isi berat';
                return;
            }
            const rate = parseFloat(selected.dataset.rate) || 0;
            const total = Math.round(weight * rate);
            coinsPreview.textContent = new Intl.NumberFormat('id-ID').format(total) + ' Coins';
            catPreview.textContent = `${selected.dataset.name} (${new Intl.NumberFormat('id-ID').format(rate)}/kg × ${weight} kg)`;
        }

        weightInput.addEventListener('input', recalc);
        radios.forEach(r => r.addEventListener('change', recalc));
        recalc();
    });
</script>
@endpush
