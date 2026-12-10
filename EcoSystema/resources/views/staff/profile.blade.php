{{-- Halaman pengaturan profil dan kata sandi petugas --}}
@extends('layouts.staff')

@section('title', 'Profil Petugas — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Akun Petugas"
    title="Profil"
    highlight="Staff"
    subtitle="Perbarui profil pribadi Anda. Lokasi penugasan titik pengumpulan hanya dapat diubah oleh Admin." />

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3 p-md-4">
                <form action="{{ route('staff.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $staff->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Email</label>
                            <input type="email" value="{{ $staff->email }}" class="form-control bg-light" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">No. Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Foto Avatar</label>
                            <input type="file" name="avatar" accept="image/*" class="form-control">
                        </div>
                    </div>

                    <hr class="my-3">
                    <h2 class="h6 fw-bold mb-2">Ubah Kata Sandi (Opsional)</h2>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Kata Sandi Baru</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Konfirmasi Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gradient rounded-pill px-4 fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="eyebrow mb-2">Lokasi Penugasan</div>
            <h3 class="h6 fw-bold mb-1">{{ $staff->collectionPoint?->name ?? 'Belum Ditugaskan' }}</h3>
            <p class="small text-muted mb-2">{{ $staff->collectionPoint?->address ?? '-' }}</p>
            <div class="small text-muted"><i class="bi bi-clock me-1"></i>{{ $staff->collectionPoint?->operating_hours ?? '-' }}</div>
        </div>
    </div>
</div>
@endsection
