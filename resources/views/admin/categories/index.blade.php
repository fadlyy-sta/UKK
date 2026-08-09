@extends('layouts.admin')

@section('title', 'Kategori Produk - KlikKartini Backoffice')
@section('page_title', 'Kelola Kategori Produk')

@section('content')
<div class="card card-admin p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-tags text-success me-2"></i> Daftar Kategori Sembako</h5>
            <span class="text-muted small">Kelola kelompok produk toko kelontong</span>
        </div>
        <button class="btn btn-success fw-bold px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            <i class="fas fa-plus me-1"></i> Tambah Kategori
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
                <div class="card card-admin p-3 border">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-success-subtle text-success rounded-3 p-3 text-center" style="width: 60px; height: 60px;">
                            <i class="fas {{ $cat->icon ?? 'fa-folder' }} fs-3"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">{{ $cat->name }}</h6>
                            <span class="badge bg-secondary-subtle text-dark rounded-pill">{{ $cat->products_count }} Produk</span>
                        </div>
                    </div>
                    <p class="text-muted extra-small mb-3 line-clamp-2">{{ $cat->description ?? 'Tidak ada deskripsi' }}</p>
                    
                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <button class="btn btn-light btn-sm text-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $cat->id }}">
                            <i class="fas fa-edit me-1"></i> Edit
                        </button>

                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-light btn-sm text-danger" {{ $cat->products_count > 0 ? 'disabled' : '' }}>
                                <i class="fas fa-trash-alt me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Category Modal -->
            <div class="modal fade" id="editCategoryModal{{ $cat->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content rounded-4 border-0">
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Edit Kategori</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Nama Kategori</label>
                                    <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Icon Class FontAwesome (opsional)</label>
                                    <input type="text" name="icon" class="form-control" value="{{ $cat->icon }}" placeholder="fa-wheat-awn">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-dark">Deskripsi Singkat</label>
                                    <textarea name="description" class="form-control" rows="2">{{ $cat->description }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-top">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success fw-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Create Category Modal -->
<div class="modal fade" id="createCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Tambah Kategori Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Nama Kategori</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Sembako & Bahan Pokok" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Icon Class FontAwesome (opsional)</label>
                        <input type="text" name="icon" class="form-control" placeholder="fa-wheat-awn">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">URL Gambar Banner (opsional)</label>
                        <input type="url" name="image_url" class="form-control" placeholder="https://images.unsplash.com/...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Deskripsi Singkat</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Penjelasan kategori..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
