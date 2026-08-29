@extends('layouts.app')

@section('title', 'Notifikasi Saya - KlikKartini')

@section('content')
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-0"><i class="fas fa-bell text-warning me-2"></i> Notifikasi Pesanan Saya</h4>
                <span class="text-muted small">Informasi update status pengambilan pesanan Anda</span>
            </div>
            @if(Auth::user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm rounded-pill font-semibold">
                        <i class="fas fa-check-double me-1"></i> Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                @forelse($notifications as $notif)
                    <div class="card card-modern p-4 mb-3 border-start border-4 {{ $notif->read_at ? 'border-secondary bg-white' : 'border-success bg-success-subtle shadow-sm' }}">
                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="p-3 rounded-circle fs-4 {{ $notif->read_at ? 'bg-light text-secondary' : 'bg-success text-white shadow-sm' }}">
                                    <i class="fas fa-store"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <h6 class="fw-bold text-dark mb-0 fs-6">{{ $notif->data['title'] ?? 'Notifikasi' }}</h6>
                                        @if(!$notif->read_at)
                                            <span class="badge bg-danger extra-small">BARU</span>
                                        @endif
                                    </div>
                                    <p class="text-secondary small mb-2">{{ $notif->data['message'] ?? '' }}</p>
                                    <span class="text-muted extra-small">
                                        <i class="fas fa-clock me-1"></i> {{ \App\Helpers\Helper::tgl_indo($notif->created_at, true) }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('notifications.read', $notif->id) }}" class="btn btn-sm {{ $notif->read_at ? 'btn-outline-secondary' : 'btn-success' }} rounded-pill font-semibold px-3">
                                    Lihat Pesanan <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card card-modern text-center p-5">
                        <div class="p-4 rounded-circle bg-light mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-bell-slash fs-1 text-muted"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Belum Ada Notifikasi</h5>
                        <p class="text-secondary small mb-0">Notifikasi status pesanan Anda akan muncul di sini.</p>
                    </div>
                @endforelse

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
