@extends('layouts.app')

@section('title', 'Daftar Akun Baru - KlikKartini')

@section('content')
<section class="py-5 my-md-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card card-modern p-4 p-md-5">
                    <div class="text-center mb-4">
                        <a href="{{ route('home') }}" class="navbar-brand navbar-brand-logo fs-2 text-decoration-none">
                            <i class="fas fa-shopping-basket me-2"></i>Klik<span>Kartini</span>
                        </a>
                        <h4 class="fw-bold text-dark mt-3 mb-1">Buat Akun KlikKartini</h4>
                        <p class="text-muted small">Nikmati kemudahan belanja sembako dan promo harian</p>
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

                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control bg-light" placeholder="Contoh: Budi Santoso" value="{{ old('name') }}" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Email Address</label>
                                <input type="email" name="email" class="form-control bg-light" placeholder="budi@gmail.com" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Nomor Handphone (WA)</label>
                                <input type="tel" inputmode="numeric" name="phone" class="form-control bg-light" placeholder="081234567890" value="{{ old('phone') }}" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                <small class="text-muted extra-small">Hanya boleh diisi angka</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Alamat Utama Pengiriman (Opsional)</label>
                            <textarea name="address" class="form-control bg-light" rows="2" placeholder="Nama Jalan, RT/RW, Kecamatan, Kota...">{{ old('address') }}</textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Password</label>
                                <input type="password" name="password" class="form-control bg-light" placeholder="Minimal 8 Karakter" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control bg-light" placeholder="Ulangi Password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-kk-primary w-100 py-3 mb-3 fw-bold fs-6">
                            <i class="fas fa-user-check me-2"></i> Daftar Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-3 pt-3 border-top">
                        <p class="small text-secondary mb-0">
                            Sudah memiliki akun? <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Masuk Ke Akun</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
