{{-- Halaman manajemen akun petugas (Staff) dan penempatan lokasi tugasnya --}}
@extends('layouts.admin')

@section('title', 'Manajemen Staff — Admin Eco Systema')
@section('breadcrumb', 'Staff')

@section('content')
<x-page-header
    eyebrow="Master Data"
    title="Manajemen"
    highlight="Staff"
    subtitle="Kelola petugas bank sampah dan penempatan titik pengumpulan masing-masing.">
    <x-slot:actions>
        <button type="button" class="btn btn-sm btn-gradient rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addStaffModal">
            <i class="bi bi-person-plus me-1"></i> Tambah Staff
        </button>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4 p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle js-datatable">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Nama &amp; Email</th>
                    <th>No. Telepon</th>
                    <th>Titik Pengumpulan</th>
                    <th>Pemeriksaan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staffMembers as $st)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $st->name }}</div>
                            <small class="text-muted">{{ $st->email }}</small>
                        </td>
                        <td class="small">{{ $st->phone ?? '-' }}</td>
                        <td>{{ $st->collectionPoint?->name ?? '-' }}</td>
                        <td>{{ $st->inspected_submissions_count }}×</td>
                        <td><x-status-badge :status="$st->status" /></td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill" data-bs-toggle="modal" data-bs-target="#editStaffModal{{ $st->id }}">
                                Edit
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($staffMembers->hasPages())
        <div class="mt-3">{{ $staffMembers->links() }}</div>
    @endif
</div>

<!-- Modal Tambah Staff -->
<div class="modal fade" id="addStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Tambah Akun Staff Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.staff.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">No. Telepon</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Titik Pengumpulan</label>
                        <select name="collection_point_id" class="form-select" required>
                            @foreach($collectionPoints as $cp)
                                <option value="{{ $cp->id }}">{{ $cp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Kata Sandi Awal</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-gradient rounded-pill px-3">Simpan Staff</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modals Edit Staff -->
@foreach($staffMembers as $st)
    <div class="modal fade" id="editStaffModal{{ $st->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Edit Staff: {{ $st->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.staff.update', $st) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ $st->name }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">No. Telepon</label>
                            <input type="text" name="phone" value="{{ $st->phone }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Titik Pengumpulan</label>
                            <select name="collection_point_id" class="form-select" required>
                                @foreach($collectionPoints as $cp)
                                    <option value="{{ $cp->id }}" {{ $st->collection_point_id === $cp->id ? 'selected' : '' }}>{{ $cp->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Status Akun</label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ $st->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="suspended" {{ $st->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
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
