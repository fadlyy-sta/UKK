@extends('layouts.admin')

@section('title', 'Sampah Produk (Soft Deleted) - KlikKartini Backoffice')
@section('page_title', 'Sampah Produk (Trash)')

@section('content')
<div class="card card-admin p-4">
    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-trash-alt text-danger me-2"></i> Tong Sampah Produk</h5>
            <span class="text-muted small">Produk yang dihapus sementara (Soft Delete) dapat dipulihkan atau dihapus permanen</span>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Produk
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga Base</th>
                    <th class="text-center">Tanggal Dihapus</th>
                    <th class="text-center">Aksi Pemulihan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <img src="{{ $product->primaryImage->image_path ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80' }}" class="rounded-3 opacity-75" width="50" height="50" style="object-fit: cover;">
                        </td>
                        <td>
                            <strong class="text-dark d-block">{{ $product->name }}</strong>
                        </td>
                        <td>
                            <span class="badge badge-category">{{ $product->category->name }}</span>
                        </td>
                        <td class="text-end small">
                            {{ \App\Helpers\Helper::rp($product->price) }}
                        </td>
                        <td class="text-center text-muted small">
                            {{ \App\Helpers\Helper::tgl_indo($product->deleted_at, true) }}
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <!-- Restore Action -->
                                <form action="{{ route('admin.products.restore', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm fw-bold px-3" title="Pulihkan Produk">
                                        <i class="fas fa-undo me-1"></i> Restore
                                    </button>
                                </form>

                                <!-- Hard Delete Action -->
                                <form action="{{ route('admin.products.forceDelete', $product->id) }}" method="POST" onsubmit="return confirm('PERINGATAN: Menghapus permanen akan menghilangkan data produk dan tidak dapat dikembalikan! Lanjutkan?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold px-3" title="Hapus Permanen">
                                        <i class="fas fa-times me-1"></i> Hard Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tong sampah kosong. Tidak ada produk yang dihapus.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
