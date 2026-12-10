{{-- Halaman pengaturan profil, avatar, dan kata sandi pengguna --}}
@extends('layouts.user')

@section('title', 'Profil Saya — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Akun Saya"
    title="Profil"
    highlight="Pengguna"
    subtitle="Perbarui informasi pribadi dan kata sandi akun Eco Systema Anda." />

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3 p-md-4">
                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Email (Read-Only)</label>
                            <input type="email" value="{{ $user->email }}" class="form-control bg-light" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">No. Telepon / WhatsApp</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Foto Avatar (Opsional)</label>
                            <input type="file" name="avatar" accept="image/*" class="form-control">
                        </div>
                    </div>

                    <hr class="my-3">
                    <h2 class="h6 fw-bold mb-2">Ubah Kata Sandi (Kosongkan jika tidak ingin mengganti)</h2>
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
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
            @if($user->avatar)
                <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" class="rounded-circle mx-auto mb-2 object-fit-cover" style="width:76px;height:76px;">
            @else
                <div class="rounded-circle bg-success text-white fw-bold d-inline-flex align-items-center justify-content-center mx-auto mb-2 fs-4" style="width:76px;height:76px;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <h3 class="h6 fw-bold mb-1">{{ $user->name }}</h3>
            <p class="small text-muted mb-2">{{ $user->email }}</p>
            <div><x-status-badge :status="$user->status" /></div>
        </div>
    </div>
</div>
@endsection
