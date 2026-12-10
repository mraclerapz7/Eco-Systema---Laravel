{{-- Halaman formulir pendaftaran akun pengguna baru --}}
@extends('layouts.guest')

@section('title', 'Daftar Akun — Eco Systema')

@section('content')
<section class="min-vh-100 d-flex align-items-center py-5" style="padding-top: 7.5rem !important; background: linear-gradient(135deg, #ECFDF5 0%, #F8FAFC 60%, #F0FDF4 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success mb-3" style="width:56px;height:56px;">
                                <i class="bi bi-person-plus fs-3"></i>
                            </div>
                            <h1 class="h3 fw-bold mb-1">Bergabung dengan Eco Systema</h1>
                            <p class="text-muted small mb-0">Ubah sampah terpilah Anda menjadi Eco Coins dan dukung ekonomi sirkular.</p>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger rounded-3 small">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap Anda" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label fw-semibold small">Nomor Telepon / WhatsApp</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx">
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-sm-6">
                                    <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
                                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 6 karakter" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Sandi</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                                <label class="form-check-label small text-muted" for="terms">
                                    Saya menyetujui Syarat &amp; Ketentuan serta Kebijakan Privasi Eco Systema.
                                </label>
                            </div>

                            <button type="submit" class="btn btn-gradient w-100 rounded-pill py-2.5 fw-bold">
                                Create Account <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </form>

                        <div class="my-4 d-flex align-items-center gap-2 text-muted small">
                            <hr class="flex-grow-1 my-0"><span>atau daftar cepat</span><hr class="flex-grow-1 my-0">
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-secondary w-100 rounded-pill btn-sm" disabled title="Segera hadir">
                                    <i class="bi bi-google me-1"></i> Google
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-secondary w-100 rounded-pill btn-sm" disabled title="Segera hadir">
                                    <i class="bi bi-apple me-1"></i> Apple
                                </button>
                            </div>
                        </div>

                        <div class="text-center mt-4 pt-3 border-top">
                            <p class="small text-muted mb-0">
                                Sudah punya akun?
                                <a href="{{ route('login') }}" class="fw-bold text-success text-decoration-none">Masuk di sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
