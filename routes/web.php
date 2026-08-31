<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\MidtransNotificationController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminExpiryController;

/*
|--------------------------------------------------------------------------
| 1. RUTE PUBLIK & HALAMAN INFORMASI (PUBLIC ROUTES)
|--------------------------------------------------------------------------
| Rute-rute ini dapat diakses oleh siapa saja (tamu maupun user yang login)
| tanpa memerlukan autentikasi.
*/
// Halaman Utama dan Informasi Statis Toko
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/cara-belanja', [HomeController::class, 'howToShop'])->name('howToShop');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::get('/pickup-info', [HomeController::class, 'pickupInfo'])->name('pickupInfo');

// Katalog dan Detail Produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Toggle Wishlist Publik (Jika tamu klik wishlist, sistem akan meminta login secara halus)
Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

/*
|--------------------------------------------------------------------------
| 2. RUTE WEBHOOK NOTIFIKASI MIDTRANS (PAYMENT GATEWAY)
|--------------------------------------------------------------------------
| Endpoint ini dipanggil otomatis oleh server Midtrans (HTTP POST Callback)
| saat status pembayaran berubah. Rute ini dikecualikan dari proteksi CSRF.
*/
Route::post('/midtrans/notification', [MidtransNotificationController::class, 'handle'])->name('midtrans.notification');
Route::post('/api/midtrans/notification', [MidtransNotificationController::class, 'handle']);

/*
|--------------------------------------------------------------------------
| 3. RUTE AUTENTIKASI PENGGUNA TAMU (GUEST AUTH ROUTES)
|--------------------------------------------------------------------------
| Rute ini hanya bisa diakses oleh pengunjung yang BELUM login (guest).
| Jika sudah login, user akan otomatis dialihkan oleh middleware 'guest'.
*/
Route::middleware('guest')->group(function () {
    // Form dan Proses Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Form dan Proses Pendaftaran Akun Baru
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Form dan Proses Reset/Lupa Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('forgot-password');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
});

// Proses Logout (Hanya melalui request POST demi keamanan)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| 4. RUTE KERANJANG BELANJA (CART ROUTES)
|--------------------------------------------------------------------------
| Rute untuk mengelola item belanjaan pelanggan (melihat, menambah,
| mengubah kuantitas, dan menghapus item dari keranjang).
*/
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'store'])->name('cart.add');
Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

/*
|--------------------------------------------------------------------------
| 5. RUTE PELANGGAN TERAUTENTIKASI (AUTHENTICATED CUSTOMER ROUTES)
|--------------------------------------------------------------------------
| Rute-rute ini hanya dapat diakses oleh pengguna yang sudah login (auth)
| dan memiliki hak akses sebagai pelanggan (UserMiddleware).
*/
Route::middleware(['auth', \App\Http\Middleware\UserMiddleware::class])->group(function () {
    // --- Checkout & Transaksi ---
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

    // --- Manajemen Pesanan Customer ---
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/snap-token', [OrderController::class, 'getSnapToken'])->name('orders.snapToken');
    Route::post('/orders/{order}/upload-payment', [OrderController::class, 'uploadPaymentProof'])->name('orders.uploadPayment');
    Route::post('/orders/{order}/confirm-received', [OrderController::class, 'confirmReceived'])->name('orders.confirmReceived');

    // --- Notifikasi Akun Pelanggan ---
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    // --- Wishlist / Daftar Keinginan Pelanggan ---
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // --- Manajemen Profil & Buku Alamat Pengiriman Pelanggan ---
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/address', [ProfileController::class, 'storeAddress'])->name('profile.address.store');
    Route::put('/profile/address/{address}', [ProfileController::class, 'updateAddress'])->name('profile.address.update');
    Route::post('/profile/address/{address}/primary', [ProfileController::class, 'setPrimaryAddress'])->name('profile.address.primary');
    Route::delete('/profile/address/{address}', [ProfileController::class, 'deleteAddress'])->name('profile.address.delete');
});

/*
|--------------------------------------------------------------------------
| 6. RUTE PANEL ADMINISTRATOR (ADMIN BACKOFFICE ROUTES)
|--------------------------------------------------------------------------
| Rute khusus Administrator untuk mengelola toko (CRUD data, laporan, pesanan).
| Dilindungi oleh middleware 'auth' dan 'AdminMiddleware' serta prefix URL '/admin'.
*/
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Statistik Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Monitoring Produk Mendekati / Lewat Tanggal Kedaluwarsa (FEFO)
    Route::get('/expiry-monitoring', [AdminExpiryController::class, 'index'])->name('expiry.index');

    // Manajemen Produk & Tempat Sampah (Soft Delete, Restore, Hapus Permanen)
    Route::get('/products/trash', [AdminProductController::class, 'trash'])->name('products.trash');
    Route::post('/products/{id}/restore', [AdminProductController::class, 'restore'])->name('products.restore');
    Route::delete('/products/{id}/force-delete', [AdminProductController::class, 'forceDelete'])->name('products.forceDelete');
    Route::resource('products', AdminProductController::class);

    // Manajemen Kategori Produk (CRUD Kategori kecuali create, show, edit karena menggunakan modal)
    Route::resource('categories', AdminCategoryController::class)->except(['create', 'show', 'edit']);

    // Manajemen Data Pelanggan / Customer
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');

    // Manajemen Pesanan Masuk & Pembaruan Status Transaksi oleh Admin
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Laporan Penjualan & Ekspor Dokumen PDF
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [AdminReportController::class, 'exportPdf'])->name('reports.pdf');
});
