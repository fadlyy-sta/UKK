@extends('layouts.app')

@section('title', 'Profil Saya - KlikKartini')

@section('content')
<div class="py-3 bg-light border-bottom">
    <div class="container">
        <h4 class="fw-bold text-dark mb-0"><i class="fas fa-user-circle text-success me-2"></i> Pengaturan Profil Akun</h4>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left Info Sidebar -->
            <div class="col-lg-4">
                <div class="card card-modern p-4 text-center">
                    <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=16A34A&color=fff' }}" class="rounded-circle mx-auto mb-3 border border-3 border-success" width="100" height="100" style="object-fit: cover;">
                    <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                    <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill mb-3">{{ ucfirst($user->role) }}</span>

                    <div class="text-start border-top pt-3 extra-small text-secondary">
                        <div class="mb-2"><i class="fas fa-envelope me-2 text-success"></i> {{ $user->email }}</div>
                        <div class="mb-2"><i class="fas fa-phone me-2 text-success"></i> {{ $user->phone ?? 'Belum diisi' }}</div>
                        <div><i class="fas fa-calendar-alt me-2 text-success"></i> Bergabung {{ \App\Helpers\Helper::tgl_indo($user->created_at) }}</div>
                    </div>
                </div>
            </div>

            <!-- Right Forms Tabs -->
            <div class="col-lg-8">
                <!-- Update Profile Info Form -->
                <div class="card card-modern p-4 mb-4">
                    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-edit text-success me-2"></i> Edit Data Diri</h5>

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control bg-light" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Email Address</label>
                                <input type="email" name="email" class="form-control bg-light" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Nomor Telepon / WA</label>
                                <input type="text" name="phone" class="form-control bg-light" value="{{ old('phone', $user->phone) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Foto Profil (Avatar)</label>
                                <input type="file" name="avatar" class="form-control bg-light" accept="image/*">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-kk-primary btn-sm fw-bold px-4">
                            Simpan Perubahan Profil
                        </button>
                    </form>
                </div>

                <!-- Address Management Card -->
                <div class="card card-modern p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0"><i class="fas fa-map-marked-alt text-danger me-2"></i> Daftar Alamat Tersimpan</h5>
                        <button class="btn btn-outline-success btn-sm rounded-pill fw-bold" data-bs-toggle="collapse" data-bs-target="#addAddressCollapse">
                            <i class="fas fa-plus me-1"></i> Tambah Alamat
                        </button>
                    </div>

                    <!-- Collapsible Add Address Form -->
                    <div class="collapse mb-4" id="addAddressCollapse">
                        <div class="card p-3 bg-light border-0">
                            <h6 class="fw-bold text-dark mb-3">Form Alamat Baru</h6>
                            <form action="{{ route('profile.address.store') }}" method="POST">
                                @csrf
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <input type="text" name="recipient_name" class="form-control form-control-sm" placeholder="Nama Penerima" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="phone" class="form-control form-control-sm" placeholder="Nomor HP" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="address_label" class="form-control form-control-sm" placeholder="Label (Rumah / Kantor)" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="city" class="form-control form-control-sm" placeholder="Kota / Kabupaten" required>
                                    </div>
                                    <div class="col-12">
                                        <textarea name="full_address" class="form-control form-control-sm" rows="2" placeholder="Alamat Lengkap (Jalan, RT/RW, Kecamatan...)" required></textarea>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success btn-sm fw-bold">Simpan Alamat</button>
                            </form>
                        </div>
                    </div>

                    <!-- Addresses List -->
                    <div class="d-flex flex-column gap-3">
                        @forelse($user->addresses as $addr)
                            <div class="card p-3 border rounded-3 d-flex flex-row justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-secondary mb-1">{{ $addr->address_label }}</span>
                                    @if($addr->is_primary)
                                        <span class="badge bg-success mb-1">Utama</span>
                                    @endif
                                    <h6 class="fw-bold text-dark mb-1 small">{{ $addr->recipient_name }} ({{ $addr->phone }})</h6>
                                    <p class="text-secondary extra-small mb-0">{{ $addr->full_address }}, {{ $addr->city }}</p>
                                </div>
                                <form action="{{ route('profile.address.delete', $addr->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0" title="Hapus Alamat"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Belum ada alamat tersimpan.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Update Password Form -->
                <div class="card card-modern p-4">
                    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-lock text-warning me-2"></i> Ubah Password</h5>

                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Password Saat Ini</label>
                                <input type="password" name="current_password" class="form-control bg-light" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Password Baru</label>
                                <input type="password" name="password" class="form-control bg-light" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-dark">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control bg-light" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning btn-sm fw-bold px-4">
                            Perbarui Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
