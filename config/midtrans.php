<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Payment Gateway Midtrans
    |--------------------------------------------------------------------------
    | File ini berisi pengaturan dan kredensial untuk menghubungkan aplikasi kita dengan Midtrans.
    | Data ini diambil dari file .env (environment) agar tetap aman dan tidak terpublikasi.
    */
    
    // Server Key bersifat rahasia dan HANYA digunakan di sisi server (backend) untuk membuat token dan memverifikasi pembayaran.
    'server_key'    => env('MIDTRANS_SERVER_KEY'),
    
    // Client Key digunakan secara terbuka di sisi tampilan (frontend/browser) untuk memunculkan pop-up Snap pembayaran.
    'client_key'    => env('MIDTRANS_CLIENT_KEY'),
    
    // Menentukan mode Midtrans.
    // Jika false (Sandbox), pembayaran hanya bersifat simulasi/testing menggunakan kartu fiktif.
    // Jika true (Production), aplikasi siap menerima uang sungguhan dari pelanggan.
    'is_production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
    
    // Membersihkan data dan mencegah injeksi ke sistem Midtrans.
    'is_sanitized'  => filter_var(env('MIDTRANS_IS_SANITIZED', true), FILTER_VALIDATE_BOOLEAN),
    
    // Mengaktifkan fitur keamanan 3D Secure untuk metode pembayaran kartu kredit (wajib ada OTP dari bank).
    'is_3ds'        => filter_var(env('MIDTRANS_IS_3DS', true), FILTER_VALIDATE_BOOLEAN),

    // Alamat URL untuk memuat kode JavaScript dari Midtrans. URL akan berbeda antara mode simulasi (sandbox) dan mode produksi (production).
    'snap_url'      => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN)
                        ? 'https://app.midtrans.com/snap/snap.js'
                        : 'https://app.sandbox.midtrans.com/snap/snap.js',
];
