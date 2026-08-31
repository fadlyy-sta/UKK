@extends('layouts.app')

@section('title', 'Profil Saya - KlikKartini')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <h3 class="fw-extrabold text-dark mb-1"><i class="fas fa-user-circle text-teal me-2"></i> Profil & Pengaturan Akun</h3>
        <span class="text-muted small">Kelola informasi pribadi, foto profil, dan kata sandi Anda</span>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <!-- Sidebar Profile Card & Avatar Preview / Zoom -->
            <div class="col-lg-5 col-md-6">
                <div class="card card-modern p-4 text-center border-0 bg-white shadow-sm">
                    <div class="position-relative d-inline-block mx-auto mb-3">
                        @php
                            $userAvatar = Auth::user()->profile_photo_url;
                        @endphp
                        <!-- Clickable Avatar Image for Lightbox Zoom -->
                        <img id="avatarImageDisplay" src="{{ $userAvatar }}" class="rounded-circle border border-4 border-teal-subtle shadow-sm cursor-pointer hover-zoom" width="140" height="140" style="object-fit: cover; transition: transform 0.2s;" title="Klik untuk memperbesar (Zoom)" onclick="openAvatarZoomModal('{{ $userAvatar }}')">
                        
                        <button type="button" class="btn btn-sm btn-light rounded-circle shadow position-absolute bottom-0 end-0 border" title="Perbesar Foto" onclick="openAvatarZoomModal(document.getElementById('avatarImageDisplay').src)">
                            <i class="fas fa-search-plus text-teal"></i>
                        </button>
                    </div>

                    <h5 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h5>
                    <span class="badge bg-teal-subtle text-teal rounded-pill px-3 py-1 mb-3 align-self-center font-semibold">
                        <i class="fas fa-shield-alt me-1"></i> Pelanggan Terverifikasi
                    </span>

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="avatarInput" class="btn btn-kk-outline btn-sm w-100 rounded-pill font-semibold">
                                <i class="fas fa-camera me-1"></i> Pilih Foto Profil Baru
                            </label>
                            <input type="file" id="avatarInput" name="avatar" class="d-none" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewAvatar(this)">
                            <small class="text-muted extra-small d-block mt-1">Format: JPG, JPEG, PNG, WEBP (Max 2MB)</small>
                        </div>

                        <!-- Real-time Preview Container (hidden by default until file chosen) -->
                        <div id="previewContainer" class="d-none mb-3 p-3 bg-light rounded-4 border">
                            <span class="text-muted extra-small d-block mb-2">Pratinjau Foto Baru:</span>
                            <img id="avatarPreviewImg" class="rounded-circle mb-3 shadow-sm border" width="90" height="90" style="object-fit: cover;">
                            <div class="d-flex gap-2 justify-content-center">
                                <button type="submit" class="btn btn-kk-primary btn-sm rounded-pill px-3 font-bold">
                                    <i class="fas fa-save me-1"></i> Simpan Foto
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" onclick="cancelAvatarPreview()">
                                    Batal
                                </button>
                            </div>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label fw-semibold small text-dark">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control form-control-sm bg-light rounded-pill px-3 py-2 border-0" value="{{ old('name', Auth::user()->name) }}" required>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label fw-semibold small text-dark">Alamat Email</label>
                            <input type="email" name="email" class="form-control form-control-sm bg-light rounded-pill px-3 py-2 border-0" value="{{ old('email', Auth::user()->email) }}" required>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label fw-semibold small text-dark">Nomor WhatsApp / HP (Angka Saja)</label>
                            <input type="tel" inputmode="numeric" name="phone" class="form-control form-control-sm bg-light rounded-pill px-3 py-2 border-0" value="{{ old('phone', Auth::user()->phone) }}" placeholder="081234567890" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <small class="text-muted extra-small ms-2">Digunakan untuk konfirmasi dan pengambilan pesanan di toko</small>
                        </div>

                        <button type="submit" class="btn btn-kk-primary w-100 py-2 font-bold">
                            <i class="fas fa-user-edit me-1"></i> Perbarui Profil
                        </button>
                    </form>
                </div>
            </div>

            <!-- Main Content: Password -->
            <div class="col-lg-7 col-md-6">
                <!-- Change Password Card -->
                <div class="card card-modern p-4 mb-4 border-0 bg-white shadow-sm">
                    <h5 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="fas fa-key text-teal me-2"></i> Ubah Kata Sandi</h5>
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-dark">Password Saat Ini</label>
                                <input type="password" name="current_password" class="form-control form-control-sm bg-light rounded-pill px-3 py-2 border-0" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-dark">Password Baru</label>
                                <input type="password" name="password" class="form-control form-control-sm bg-light rounded-pill px-3 py-2 border-0" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-dark">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-sm bg-light rounded-pill px-3 py-2 border-0" required>
                            </div>
                        </div>
                        <div class="mt-3 text-end">
                            <button type="submit" class="btn btn-kk-outline btn-sm px-4 font-bold">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Store Location Info Card -->
                <div class="card card-modern p-4 border-0 bg-white shadow-sm">
                    <h5 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="fas fa-store text-teal me-2"></i> Informasi Pengambilan Pesanan</h5>
                    <div class="p-3 bg-light rounded-4 border">
                        <strong class="text-dark d-block mb-1 fs-6"><i class="fas fa-building text-teal me-2"></i> Toko Kartini</strong>
                        <p class="text-secondary small mb-2">
                            Toko Kartini, Genuk, Kota Semarang, Jawa Tengah 50117
                        </p>
                        <span class="badge bg-teal-subtle text-teal border border-teal extra-small font-semibold">
                            <i class="fas fa-shopping-bag me-1"></i> Sistem Pesanan: PICKUP ONLY (Ambil di Toko)
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lightbox Avatar Zoom -->
<div class="modal fade" id="zoomAvatarModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg bg-dark text-white">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold text-white small"><i class="fas fa-user-circle me-1 text-teal"></i> Foto Profil {{ Auth::user()->name }}</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img id="zoomedAvatarImg" src="" class="img-fluid rounded-4 shadow" style="max-height: 350px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Real-time Avatar Preview Function
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];

            // Validate File Size (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran File Terlalu Besar',
                    text: 'Ukuran file foto maksimal adalah 2MB.',
                    confirmButtonColor: '#0D9488',
                    customClass: { popup: 'rounded-4' }
                });
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreviewImg').src = e.target.result;
                document.getElementById('previewContainer').classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        }
    }

    function cancelAvatarPreview() {
        document.getElementById('avatarInput').value = '';
        document.getElementById('previewContainer').classList.add('d-none');
    }

    // Lightbox Avatar Zoom Function
    function openAvatarZoomModal(imgSrc) {
        document.getElementById('zoomedAvatarImg').src = imgSrc;
        const modal = new bootstrap.Modal(document.getElementById('zoomAvatarModal'));
        modal.show();
    }
</script>
@endsection
