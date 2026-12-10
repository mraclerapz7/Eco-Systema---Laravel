{{-- Halaman manajemen master titik pengumpulan (Bank Sampah) dan koordinatnya --}}
@extends('layouts.admin')

@section('title', 'Lokasi Pengumpulan — Admin Eco Systema')
@section('breadcrumb', 'Lokasi Pengumpulan')

@section('content')
<x-page-header
    eyebrow="Master Data"
    title="Titik"
    highlight="Pengumpulan"
    subtitle="Kelola lokasi Bank Sampah Eco Systema beserta koordinat peta Leaflet dan jam operasional.">
    <x-slot:actions>
        <button type="button" class="btn btn-sm btn-gradient rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addPointModal">
            <i class="bi bi-geo-alt-fill me-1"></i> Tambah Lokasi Baru
        </button>
    </x-slot:actions>
</x-page-header>

<!-- Overview Map -->
<div class="card border-0 shadow-sm rounded-4 p-2 mb-3">
    <div id="adminPointsMap" style="height: 260px; width: 100%;"></div>
</div>

<!-- Table -->
<div class="card border-0 shadow-sm rounded-4 p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle js-datatable">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Nama Lokasi</th>
                    <th>Alamat &amp; Jam Buka</th>
                    <th>Koordinat</th>
                    <th>Staff / Setoran</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($points as $pt)
                    <tr>
                        <td class="fw-bold">{{ $pt->name }}</td>
                        <td class="small">
                            <div>{{ $pt->address }}</div>
                            <span class="text-muted">{{ $pt->operating_hours ?? '-' }} • {{ $pt->phone ?? '-' }}</span>
                        </td>
                        <td class="small"><code>{{ $pt->latitude }}, {{ $pt->longitude }}</code></td>
                        <td class="small">{{ $pt->staff_count }} staff • {{ $pt->submissions_count }} setoran</td>
                        <td>
                            <span class="badge rounded-pill {{ $pt->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $pt->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill" data-bs-toggle="modal" data-bs-target="#editPointModal{{ $pt->id }}">Edit</button>
                            <form action="{{ route('admin.collection-points.destroy', $pt) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus / nonaktifkan lokasi ini?')">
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
    @if($points->hasPages())
        <div class="mt-3">{{ $points->links() }}</div>
    @endif
</div>

<!-- Add Point Modal -->
<div class="modal fade" id="addPointModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Tambah Titik Pengumpulan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.collection-points.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lokasi</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Alamat Lengkap</label>
                        <textarea name="address" rows="2" class="form-control" required></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Latitude</label>
                            <input type="text" name="latitude" class="form-control" value="-6.5971" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Longitude</label>
                            <input type="text" name="longitude" class="form-control" value="106.8060" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">No. Telepon</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Jam Operasional</label>
                            <input type="text" name="operating_hours" class="form-control" placeholder="08:00 - 16:00 WIB">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-gradient rounded-pill px-3">Simpan Lokasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modals -->
@foreach($points as $pt)
    <div class="modal fade" id="editPointModal{{ $pt->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Edit Lokasi: {{ $pt->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.collection-points.update', $pt) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lokasi</label>
                            <input type="text" name="name" value="{{ $pt->name }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Alamat Lengkap</label>
                            <textarea name="address" rows="2" class="form-control" required>{{ $pt->address }}</textarea>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Latitude</label>
                                <input type="text" name="latitude" value="{{ $pt->latitude }}" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Longitude</label>
                                <input type="text" name="longitude" value="{{ $pt->longitude }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">No. Telepon</label>
                                <input type="text" name="phone" value="{{ $pt->phone }}" class="form-control">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Jam Operasional</label>
                                <input type="text" name="operating_hours" value="{{ $pt->operating_hours }}" class="form-control">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="is_active" class="form-select" required>
                                <option value="1" {{ $pt->is_active ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ !$pt->is_active ? 'selected' : '' }}>Nonaktif</option>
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

@push('scripts')
@vite(['resources/js/map.js'])
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        window.initEcoMap('adminPointsMap', @json($points->items()), []);
    });
</script>
@endpush
