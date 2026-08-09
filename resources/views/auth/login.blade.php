@extends('layouts.app')

@section('title', 'Masuk Akun - KlikKartini')

@section('content')
<section class="py-5 my-md-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card card-modern p-4 p-md-5">
                    <div class="text-center mb-4">
                        <a href="{{ route('home') }}" class="navbar-brand navbar-brand-logo fs-2 text-decoration-none">
                            <i class="fas fa-shopping-basket me-2"></i>Klik<span>Kartini</span>
                        </a>
                        <h4 class="fw-bold text-dark mt-3 mb-1">Selamat Datang Kembali</h4>
                        <p class="text-muted small">Silakan masuk ke akun KlikKartini Anda</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger rounded-3 small mb-4">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control bg-light border-start-0 ps-0" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-semibold small text-dark mb-0">Password</label>
                                <a href="{{ route('forgot-password') }}" class="small text-success text-decoration-none fw-semibold">Lupa Password?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control bg-light border-start-0 ps-0" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="rememberCheck">
                            <label class="form-check-label small text-secondary" for="rememberCheck">Ingat Saya di Perangkat Ini</label>
                        </div>

                        <button type="submit" class="btn btn-kk-primary w-100 py-3 mb-3 fw-bold fs-6">
                            <i class="fas fa-sign-in-alt me-2"></i> Masuk Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-3 pt-3 border-top">
                        <p class="small text-secondary mb-0">
                            Belum punya akun? <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Daftar Akun Baru</a>
                        </p>
                    </div>
                </div>

                <!-- Demo Login Shortcut Box -->
                <div class="card card-modern p-3 mt-3 bg-success-subtle border border-success-subtle">
                    <h6 class="fw-bold text-success mb-2 small"><i class="fas fa-info-circle me-1"></i> Kredensial Demo Ujian Final Project:</h6>
                    <div class="small text-dark mb-1"><strong>Admin:</strong> admin@klikkartini.com / password123</div>
                    <div class="small text-dark"><strong>Customer:</strong> user@klikkartini.com / password123</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
