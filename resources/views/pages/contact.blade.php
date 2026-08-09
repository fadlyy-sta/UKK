@extends('layouts.app')

@section('title', 'Hubungi Kami - KlikKartini')

@section('content')
<div class="py-5 bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold mb-2">Layanan Bantuan</span>
                <h2 class="fw-bold text-dark mb-3">Hubungi Tim KlikKartini</h2>
                <p class="text-secondary mb-4">Kami siap membantu menjawab pertanyaan seputar produk, pemesanan, dan pengiriman sembako Anda.</p>

                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success text-white rounded-circle p-3"><i class="fas fa-map-marker-alt fs-5"></i></div>
                        <div>
                            <strong class="text-dark d-block">Alamat Toko Utama</strong>
                            <span class="text-muted small">Jl. Kartini No. 45, Coblong, Kota Bandung, Jawa Barat</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success text-white rounded-circle p-3"><i class="fas fa-phone fs-5"></i></div>
                        <div>
                            <strong class="text-dark d-block">Customer Care & WA</strong>
                            <span class="text-muted small">0812-3456-7890 / (022) 7890-1234</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success text-white rounded-circle p-3"><i class="fas fa-envelope fs-5"></i></div>
                        <div>
                            <strong class="text-dark d-block">Email Support</strong>
                            <span class="text-muted small">support@klikkartini.com</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card card-modern p-4 p-md-5 bg-light border-0">
                    <h4 class="fw-bold text-dark mb-3">Kirim Pesan Langsung</h4>
                    <form onsubmit="event.preventDefault(); Swal.fire({icon:'success', title:'Pesan Terkirim!', text:'Terima kasih! Tim kami akan segera membalas pesan Anda.', customClass:{popup:'rounded-4'}});">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Nama Anda</label>
                                <input type="text" class="form-control bg-white" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-dark">Email</label>
                                <input type="email" class="form-control bg-white" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-dark">Subjek Pesan</label>
                                <input type="text" class="form-control bg-white" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-dark">Pesan Anda</label>
                                <textarea class="form-control bg-white" rows="4" required></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-kk-primary fw-bold px-4 py-2">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
