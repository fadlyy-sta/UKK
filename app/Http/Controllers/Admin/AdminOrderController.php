<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\OrderReadyForPickupNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Controller untuk mengelola pesanan (order).
 * Menangani daftar pesanan, detail pesanan, dan pembaruan status pesanan.
 */
class AdminOrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan.
     * Dilengkapi dengan fitur filter status dan pencarian.
     */
    public function index(Request $request)
    {
        // Mengambil data pesanan beserta relasi user, produk, dan pembayaran
        $query = Order::with(['user', 'orderItems.product', 'payment']);

        // Filter berdasarkan status pesanan jika dipilih
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Fitur pencarian berdasarkan nomor invoice, nama, atau nomor telepon penerima
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('recipient_name', 'like', "%{$search}%")
                  ->orWhere('recipient_phone', 'like', "%{$search}%");
            });
        }

        // Mengambil data terbaru dengan pagination (10 data per halaman)
        $orders = $query->latest()->paginate(10)->withQueryString();

        // Menghitung jumlah pesanan untuk setiap status untuk ditampilkan di dashboard
        $statusCounts = [
            'Semua'               => Order::count(),
            'Menunggu Pembayaran' => Order::where('status', 'Menunggu Pembayaran')->count(),
            'Diproses'            => Order::where('status', 'Diproses')->count(),
            'Siap Diambil'        => Order::where('status', 'Siap Diambil')->count(),
            'Sudah Diambil'       => Order::where('status', 'Sudah Diambil')->count(),
            'Selesai'             => Order::where('status', 'Selesai')->count(),
            'Dibatalkan'          => Order::where('status', 'Dibatalkan')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    /**
     * Menampilkan detail spesifik dari satu pesanan.
     */
    public function show(Order $order)
    {
        // Memuat relasi terkait untuk menampilkan detail lengkap
        $order->load(['user', 'orderItems.product', 'payment', 'address']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Memperbarui status dari sebuah pesanan.
     * Mengirimkan notifikasi kepada pelanggan jika status berubah menjadi 'Siap Diambil'.
     */
    public function updateStatus(Request $request, Order $order)
    {
        // Validasi status baru harus sesuai dengan pilihan yang diizinkan
        $request->validate([
            'status' => ['required', 'in:Menunggu Pembayaran,Diproses,Dikemas,Dikirim,Sudah Tiba,Siap Diambil,Sudah Diambil,Selesai,Dibatalkan'],
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        // Ubah status
        $order->status = $newStatus;

        // Jika pesanan selesai atau sudah diambil, catat waktu penyelesaian
        if (in_array($newStatus, ['Sudah Diambil', 'Selesai'])) {
            $order->received_at = $order->received_at ?? now();
            $order->paid_at = $order->paid_at ?? now();
        }

        $order->save();

        // Kirim notifikasi HANYA jika status berubah menjadi "Siap Diambil" dari status sebelumnya
        if ($oldStatus !== 'Siap Diambil' && $newStatus === 'Siap Diambil' && $order->user) {
            try {
                $order->user->notify(new OrderReadyForPickupNotification($order));
            } catch (\Exception $e) {
                // Catat error ke log jika notifikasi gagal terkirim
                Log::warning("Gagal mengirim notifikasi Siap Diambil untuk order #{$order->id}: " . $e->getMessage());
            }
        }

        return back()->with('success', 'Status pesanan #' . $order->invoice_number . ' berhasil diperbarui menjadi "' . $order->status . '". Notifikasi telah dikirim ke pelanggan.');
    }
}
