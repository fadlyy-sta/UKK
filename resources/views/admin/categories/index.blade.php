@extends('layouts.admin')

@section('title', 'Kategori Produk - KlikKartini Backoffice')
@section('page_title', 'Kelola Kategori Produk')

@section('content')
<div class="card card-admin p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-tags text-success me-2"></i> Daftar Kategori Sembako</h5>
            <span class="text-muted small">Kelola kelompok produk, ikon library, dan logo khusus kategori toko</span>
        </div>
        <button class="btn btn-success fw-bold px-3 py-2 rounded-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            <i class="fas fa-plus me-1"></i> Tambah Kategori Baru
        </button>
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

    <div class="row g-4">
        @foreach($categories as $cat)
            <div class="col-lg-4 col-md-6">
                <div class="card card-admin p-3 border h-100 d-flex flex-column shadow-sm">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-success-subtle text-success rounded-3 p-2 text-center d-flex align-items-center justify-content-center border border-success-subtle" style="width: 60px; height: 60px;">
                            @if($cat->image)
                                <img src="{{ asset($cat->image) }}" alt="{{ $cat->name }}" class="img-fluid rounded-2" style="max-height: 44px; object-fit: contain;">
                            @else
                                <i class="fas {{ $cat->icon ?? 'fa-boxes' }} fs-3 text-success"></i>
                            @endif
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">{{ $cat->name }}</h6>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill extra-small fw-semibold">
                                <i class="fas fa-boxes me-1"></i> {{ $cat->products_count }} Produk
                            </span>
                        </div>
                    </div>

                    <p class="text-muted extra-small mb-3 line-clamp-2 flex-grow-1">{{ $cat->description ?? 'Tidak ada deskripsi' }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top extra-small">
                        <span class="text-muted">Slug: <code>{{ $cat->slug }}</code></span>
                        
                        <div class="d-flex gap-1">
                            <button class="btn btn-light btn-sm text-primary font-semibold" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $cat->id }}">
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>

                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light btn-sm text-danger font-semibold" {{ $cat->products_count > 0 ? 'disabled' : '' }} title="{{ $cat->products_count > 0 ? 'Kategori tidak dapat dihapus karena masih memiliki produk' : 'Hapus Kategori' }}">
                                    <i class="fas fa-trash-alt me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- EDIT CATEGORY MODAL -->
            <div class="modal fade" id="editCategoryModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content rounded-4 border-0 shadow-lg">
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit text-success me-2"></i> Edit Kategori: {{ $cat->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-body p-4">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold small text-dark">Nama Kategori <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold small text-dark">Deskripsi Singkat</label>
                                        <textarea name="description" class="form-control" rows="2">{{ $cat->description }}</textarea>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-icons text-primary me-2"></i> Pengaturan Ikon & Logo Kategori</h6>
                                
                                <div class="row g-4">
                                    <!-- Option A: Icon Library Selector -->
                                    <div class="col-md-6 border-end">
                                        <label class="form-label fw-semibold small text-dark mb-2">Opsi A: Pilih Dari Library Icon FontAwesome</label>
                                        
                                        <div class="mb-3">
                                            <label class="extra-small text-muted mb-1">Pilih Icon Preset Sembako:</label>
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                @php
                                                    $presetIcons = [
                                                        'fa-boxes' => 'Sembako',
                                                        'fa-wheat-awn' => 'Beras',
                                                        'fa-bottle-droplet' => 'Minyak',
                                                        'fa-wine-bottle' => 'Minuman',
                                                        'fa-cookie-bite' => 'Camilan',
                                                        'fa-soap' => 'Sabun',
                                                        'fa-heart-pulse' => 'Perawatan',
                                                        'fa-shopping-basket' => 'Belanja',
                                                        'fa-store' => 'Toko',
                                                        'fa-utensils' => 'Makanan'
                                                    ];
                                                @endphp
                                                @foreach($presetIcons as $iconClass => $labelName)
                                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1 extra-small" onclick="document.getElementById('editIconInput{{ $cat->id }}').value = '{{ $iconClass }}'; updateEditIconPreview('{{ $cat->id }}', '{{ $iconClass }}')">
                                                        <i class="fas {{ $iconClass }} me-1"></i> {{ $labelName }}
                                                    </button>
                                                @endforeach
                                            </div>

                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0" id="editIconPreviewBox{{ $cat->id }}">
                                                    <i class="fas {{ $cat->icon ?? 'fa-boxes' }} text-success fs-5"></i>
                                                </span>
                                                <input type="text" name="icon" id="editIconInput{{ $cat->id }}" class="form-control bg-light border-start-0" value="{{ $cat->icon }}" placeholder="fa-boxes" oninput="updateEditIconPreview('{{ $cat->id }}', this.value)">
                                            </div>
                                            <span class="extra-small text-muted mt-1 d-block">Ketik nama class FontAwesome (contoh: <code>fa-boxes</code>, <code>fa-soap</code>).</span>
                                        </div>
                                    </div>

                                    <!-- Option B: Upload Own Icon/Logo -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-dark mb-2">Opsi B: Upload Logo / Icon Gambar Sendiri</label>
                                        
                                        @if($cat->image)
                                            <div class="p-2 border rounded-3 bg-light d-flex align-items-center gap-3 mb-3">
                                                <img src="{{ asset($cat->image) }}" class="rounded-2" width="45" height="45" style="object-fit: contain;">
                                                <div>
                                                    <span class="extra-small font-semibold text-dark d-block">Logo Saat Ini Digunakan</span>
                                                    <div class="form-check extra-small text-danger mb-0">
                                                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImgEdit{{ $cat->id }}">
                                                        <label class="form-check-label text-danger font-semibold" for="removeImgEdit{{ $cat->id }}">
                                                            Hapus logo ini & pakai icon library
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="mb-3">
                                            <input type="file" name="image" class="form-control form-control-sm" accept="image/jpeg,image/png,image/jpg,image/webp,image/svg+xml" onchange="previewEditImage(this, 'editImagePreview{{ $cat->id }}')">
                                            <span class="extra-small text-muted mt-1 d-block">Format: PNG, JPG, WEBP, SVG (Maks. 2MB).</span>
                                        </div>

                                        <div id="editImagePreview{{ $cat->id }}" class="d-none text-center p-2 border rounded-3 bg-light">
                                            <span class="extra-small text-muted d-block mb-1">Preview Logo Baru:</span>
                                            <img src="" class="img-fluid rounded-2" style="max-height: 50px; object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-top">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success fw-bold px-4">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- CREATE CATEGORY MODAL -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-plus-circle text-success me-2"></i> Tambah Kategori Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold small text-dark">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Sembako & Bahan Pokok" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold small text-dark">Deskripsi Singkat</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Penjelasan singkat kategori..."></textarea>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-icons text-primary me-2"></i> Pengaturan Ikon & Logo Kategori</h6>
                    
                    <div class="row g-4">
                        <!-- Option A: Icon Library Selector -->
                        <div class="col-md-6 border-end">
                            <label class="form-label fw-semibold small text-dark mb-2">Opsi A: Pilih Dari Library Icon FontAwesome</label>
                            
                            <div class="mb-3">
                                <label class="extra-small text-muted mb-1">Pilih Icon Preset Sembako:</label>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    @foreach(['fa-boxes' => 'Sembako', 'fa-wheat-awn' => 'Beras', 'fa-bottle-droplet' => 'Minyak', 'fa-wine-bottle' => 'Minuman', 'fa-cookie-bite' => 'Camilan', 'fa-soap' => 'Sabun', 'fa-heart-pulse' => 'Perawatan', 'fa-shopping-basket' => 'Belanja'] as $iconClass => $labelName)
                                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1 extra-small" onclick="document.getElementById('createIconInput').value = '{{ $iconClass }}'; updateCreateIconPreview('{{ $iconClass }}')">
                                            <i class="fas {{ $iconClass }} me-1"></i> {{ $labelName }}
                                        </button>
                                    @endforeach
                                </div>

                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0" id="createIconPreviewBox">
                                        <i class="fas fa-boxes text-success fs-5"></i>
                                    </span>
                                    <input type="text" name="icon" id="createIconInput" class="form-control bg-light border-start-0" value="fa-boxes" placeholder="fa-boxes" oninput="updateCreateIconPreview(this.value)">
                                </div>
                                <span class="extra-small text-muted mt-1 d-block">Ketik nama class FontAwesome (contoh: <code>fa-boxes</code>, <code>fa-soap</code>).</span>
                            </div>
                        </div>

                        <!-- Option B: Upload Own Icon/Logo -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark mb-2">Opsi B: Upload Logo / Icon Gambar Sendiri</label>
                            
                            <div class="mb-3">
                                <input type="file" name="image" class="form-control form-control-sm" accept="image/jpeg,image/png,image/jpg,image/webp,image/svg+xml" onchange="previewCreateImage(this)">
                                <span class="extra-small text-muted mt-1 d-block">Format: PNG, JPG, WEBP, SVG (Maks. 2MB).</span>
                            </div>

                            <div id="createImagePreview" class="d-none text-center p-2 border rounded-3 bg-light">
                                <span class="extra-small text-muted d-block mb-1">Preview Logo Uploaded:</span>
                                <img src="" class="img-fluid rounded-2" style="max-height: 50px; object-fit: contain;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateCreateIconPreview(iconClass) {
        let box = document.getElementById('createIconPreviewBox');
        if (box) {
            box.innerHTML = `<i class="fas ${iconClass || 'fa-boxes'} text-success fs-5"></i>`;
        }
    }

    function updateEditIconPreview(catId, iconClass) {
        let box = document.getElementById('editIconPreviewBox' + catId);
        if (box) {
            box.innerHTML = `<i class="fas ${iconClass || 'fa-boxes'} text-success fs-5"></i>`;
        }
    }

    function previewCreateImage(input) {
        let previewBox = document.getElementById('createImagePreview');
        if (input.files && input.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                previewBox.querySelector('img').src = e.target.result;
                previewBox.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            previewBox.classList.add('d-none');
        }
    }

    function previewEditImage(input, previewBoxId) {
        let previewBox = document.getElementById(previewBoxId);
        if (input.files && input.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                previewBox.querySelector('img').src = e.target.result;
                previewBox.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            previewBox.classList.add('d-none');
        }
    }
</script>
@endsection
