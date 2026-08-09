@extends('layouts.admin')

@section('title', 'Kelola Pelanggan - KlikKartini Backoffice')
@section('page_title', 'Manajemen Pelanggan')

@section('content')
<div class="card card-admin p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-users text-primary me-2"></i> Daftar Pelanggan Terdaftar</h5>
            <span class="text-muted small">Melihat riwayat belanja dan informasi akun pelanggan</span>
        </div>

        <form action="{{ route('admin.customers.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm bg-light" placeholder="Cari nama, email, hp..." value="{{ request('search') }}">
            <select name="sort" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="most_orders" {{ request('sort') == 'most_orders' ? 'selected' : '' }}>Pesanan Terbanyak</option>
                <option value="highest_spent" {{ request('sort') == 'highest_spent' ? 'selected' : '' }}>Total Belanja Tertinggi</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm px-3"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Foto</th>
                    <th>Nama Pelanggan</th>
                    <th>Kontak Email & HP</th>
                    <th class="text-center">Tanggal Daftar</th>
                    <th class="text-center">Jumlah Pesanan</th>
                    <th class="text-end">Total Spent</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                    <tr>
                        <td>
                            <img src="{{ $c->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($c->name) . '&background=16A34A&color=fff' }}" class="rounded-circle" width="45" height="45" style="object-fit: cover;">
                        </td>
                        <td>
                            <strong class="text-dark d-block">{{ $c->name }}</strong>
                        </td>
                        <td>
                            <span class="text-dark small d-block">{{ $c->email }}</span>
                            <span class="text-muted extra-small">{{ $c->phone ?? 'Tanpa No HP' }}</span>
                        </td>
                        <td class="text-center small text-muted">
                            {{ \App\Helpers\Helper::tgl_indo($c->created_at) }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold">{{ $c->orders_count }} Transaksi</span>
                        </td>
                        <td class="text-end fw-bold text-success">
                            {{ \App\Helpers\Helper::rp($c->orders_sum_grand_total ?? 0) }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.customers.show', $c->id) }}" class="btn btn-light btn-sm text-primary fw-semibold">
                                <i class="fas fa-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data pelanggan terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $customers->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
