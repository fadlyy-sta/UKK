<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\OrderReadyForPickupNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'orderItems.product', 'payment']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('recipient_name', 'like', "%{$search}%")
                  ->orWhere('recipient_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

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

    public function show(Order $order)
    {
        $order->load(['user', 'orderItems.product', 'payment', 'address']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', 'in:Menunggu Pembayaran,Diproses,Dikemas,Dikirim,Sudah Tiba,Siap Diambil,Sudah Diambil,Selesai,Dibatalkan'],
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->status = $newStatus;

        if (in_array($newStatus, ['Sudah Diambil', 'Selesai'])) {
            $order->received_at = $order->received_at ?? now();
            $order->paid_at = $order->paid_at ?? now();
        }

        $order->save();

        // Dispatch Notification ONLY when transitioning to "Siap Diambil" from a different status
        if ($oldStatus !== 'Siap Diambil' && $newStatus === 'Siap Diambil' && $order->user) {
            try {
                $order->user->notify(new OrderReadyForPickupNotification($order));
            } catch (\Exception $e) {
                Log::warning("Gagal mengirim notifikasi Siap Diambil untuk order #{$order->id}: " . $e->getMessage());
            }
        }

        return back()->with('success', 'Status pesanan #' . $order->invoice_number . ' berhasil diperbarui menjadi "' . $order->status . '". Notifikasi telah dikirim ke pelanggan.');
    }
}
