{{-- Halaman manajemen master kategori sampah dan tarif Eco Coins per kilogram --}}
@extends('layouts.admin')

@section('title', 'Kategori Sampah — Admin Eco Systema')
@section('breadcrumb', 'Kategori Sampah')

@section('content')
<x-page-header
    eyebrow="Master Data"
    title="Kategori"
    highlight="Sampah"
    subtitle="Perubahan tarif Eco Coins per kilogram hanya berlaku untuk setoran baru dan tidak mengubah riwayat setoran lama.">
    <x-slot:actions>
        <button type="button" class="btn btn-sm btn-gradient rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
        </button>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4 p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle js-datatable">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Nama Kategori</th>
                    <th>Icon Class</th>
                    <th>Tarif Eco Coins / kg</th>
                    <th>Penggunaan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                    <tr>
                        <td class="fw-bold"><i class="bi {{ $cat->icon ?: 'bi-recycle' }} text-success me-2"></i>{{ $cat->name }}</td>
                        <td><code>{{ $cat->icon ?: 'bi-recycle' }}</code></td>
                        <td class="fw-bold text-success">{{ number_format($cat->coins_per_kg, 0, ',', '.') }} Coins/kg</td>
                        <td class="small text-muted">{{ $cat->submissions_count }} setoran • {{ $cat->reports_count }} laporan</td>
                        <td>
                            <span class="badge rounded-pill {{ $cat->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $cat->id }}">Edit</button>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus / nonaktifkan kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
        <div class="mt-3">{{ $categories->links() }}</div>
    @endif
</div>

<!-- Add Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Tambah Kategori Sampah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Kategori</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Plastik PET" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Bootstrap Icon (Opsional)</label>
                        <input type="text" name="icon" class="form-control" value="bi-recycle" placeholder="bi-recycle">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Eco Coins per kg</label>
                        <input type="number" step="1" min="0" name="coins_per_kg" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-gradient rounded-pill px-3">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modals -->
@foreach($categories as $cat)
    <div class="modal fade" id="editCategoryModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Edit Kategori: {{ $cat->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.categories.update', $cat) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Kategori</label>
                            <input type="text" name="name" value="{{ $cat->name }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Bootstrap Icon</label>
                            <input type="text" name="icon" value="{{ $cat->icon }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Eco Coins per kg</label>
                            <input type="number" step="1" min="0" name="coins_per_kg" value="{{ $cat->coins_per_kg }}" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="is_active" class="form-select" required>
                                <option value="1" {{ $cat->is_active ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ !$cat->is_active ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-gradient rounded-pill px-3">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
