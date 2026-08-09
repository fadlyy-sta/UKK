@extends('layouts.admin')

@section('title', 'Detail Pelanggan - KlikKartini Backoffice')
@section('page_title', 'Detail Pelanggan')

@section('content')
<div class="row g-4">
    <!-- Customer Profile Summary -->
    <div class="col-lg-4">
        <div class="card card-admin p-4 text-center">
            <img src="{{ $customer->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($customer->name) . '&background=16A34A&color=fff' }}" class="rounded-circle mx-auto mb-3 border border-3 border-success" width="90" height="90" style="object-fit: cover;">
            <h5 class="fw-bold text-dark mb-1">{{ $customer->name }}</h5>
            <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill mb-3">Customer</span>

            <div class="text-start border-top pt-3 extra-small text-secondary">
                <div class="mb-2"><i class="fas fa-envelope me-2 text-success"></i> <strong>Email:</strong> {{ $customer->email }}</div>
                <div class="mb-2"><i class="fas fa-phone me-2 text-success"></i> <strong>HP:</strong> {{ $customer->phone ?? '-' }}</div>
                <div class="mb-2"><i class="fas fa-calendar-alt me-2 text-success"></i> <strong>Tgl Daftar:</strong> {{ \App\Helpers\Helper::tgl_indo($customer->created_at) }}</div>
                <div><i class="fas fa-wallet me-2 text-success"></i> <strong>Total Belanja:</strong> {{ \App\Helpers\Helper::rp($totalSpent) }}</div>
            </div>
        </div>
    </div>

    <!-- Customer Order History -->
    <div class="col-lg-8">
        <div class="card card-admin p-4">
            <h5 class="fw-bold text-dark mb-3"><i class="fas fa-history text-success me-2"></i> Riwayat Transaksi Pelanggan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="text-secondary small">
                            <th>Invoice</th>
                            <th>Tanggal</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->orders as $ord)
                            <tr>
                                <td>
                                    <strong class="text-dark small">{{ $ord->invoice_number }}</strong>
                                </td>
                                <td class="small text-muted">
                                    {{ \App\Helpers\Helper::tgl_indo($ord->created_at) }}
                                </td>
                                <td class="text-center">
                                    {!! \App\Helpers\Helper::orderStatusBadge($ord->status) !!}
                                </td>
                                <td class="text-end fw-bold text-success small">
                                    {{ \App\Helpers\Helper::rp($ord->grand_total) }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.orders.show', $ord->id) }}" class="btn btn-light btn-sm text-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Pelanggan belum melakukan transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
