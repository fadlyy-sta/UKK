@extends('layouts.app')

@section('title', 'Lupa Password - KlikKartini')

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
                        <h4 class="fw-bold text-dark mt-3 mb-1">Reset Password Akun</h4>
                        <p class="text-muted small">Masukkan email terdaftar dan buat password baru Anda</p>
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

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Email Terdaftar</label>
                            <input type="email" name="email" class="form-control bg-light" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Password Baru</label>
                            <input type="password" name="password" class="form-control bg-light" placeholder="Minimal 8 Karakter" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-dark">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control bg-light" placeholder="Ulangi Password Baru" required>
                        </div>

                        <button type="submit" class="btn btn-kk-primary w-100 py-3 mb-3 fw-bold fs-6">
                            <i class="fas fa-key me-2"></i> Perbarui Password
                        </button>
                    </form>

                    <div class="text-center mt-3 pt-3 border-top">
                        <a href="{{ route('login') }}" class="text-secondary small text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Kembali ke Halaman Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
