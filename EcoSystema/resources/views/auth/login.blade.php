{{-- Halaman form login akun Eco Systema --}}
@extends('layouts.guest')

@section('title', 'Masuk — Eco Systema')

@section('content')
<section class="min-vh-100 d-flex align-items-center py-5" style="padding-top: 7.5rem !important; background: linear-gradient(135deg, #ECFDF5 0%, #F8FAFC 60%, #F0FDF4 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success mb-3" style="width:56px;height:56px;">
                                <i class="bi bi-leaf fs-3"></i>
                            </div>
                            <h1 class="h3 fw-bold mb-1">Selamat Datang Kembali</h1>
                            <p class="text-muted small mb-0">Masuk ke akun <strong>Eco Systema</strong> Anda untuk menyetor sampah dan memantau Eco Coins.</p>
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

                        <form method="POST" action="{{ route('login.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label fw-semibold small mb-0">Kata Sandi</label>
                                    <span class="small text-muted" title="Hubungi Admin untuk reset sandi">Lupa Kata Sandi?</span>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                            </div>

                            <button type="submit" class="btn btn-gradient w-100 rounded-pill py-2.5 fw-bold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Log In
                            </button>
                        </form>

                        <div class="text-center mt-4 pt-3 border-top">
                            <p class="small text-muted mb-2">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="fw-bold text-success text-decoration-none">Daftar Sekarang</a>
                            </p>
                        </div>

                        <div class="bg-light rounded-3 p-3 mt-3 small">
                            <div class="fw-semibold text-dark mb-1"><i class="bi bi-info-circle text-success me-1"></i>Akun Demo (Password: <code>password</code>)</div>
                            <div class="text-muted">Admin: <code>admin@ecosystema.test</code></div>
                            <div class="text-muted">Staff: <code>staff1@ecosystema.test</code></div>
                            <div class="text-muted">User: <code>user1@ecosystema.test</code></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
