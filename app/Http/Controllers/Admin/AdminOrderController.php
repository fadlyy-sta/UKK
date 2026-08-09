<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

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
            'Dikemas'             => Order::where('status', 'Dikemas')->count(),
            'Dikirim'             => Order::where('status', 'Dikirim')->count(),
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
            'status'          => ['required', 'in:Menunggu Pembayaran,Diproses,Dikemas,Dikirim,Selesai,Dibatalkan'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
        ]);

        $order->status = $request->status;

        if ($request->filled('tracking_number')) {
            $order->tracking_number = $request->tracking_number;
        }

        if ($request->status === 'Selesai' && !$order->paid_at) {
            $order->paid_at = now();
            if ($order->payment) {
                $order->payment->update(['payment_status' => 'paid', 'paid_at' => now()]);
            }
        }

        $order->save();

        return redirect()->back()->with('success', 'Status pesanan ' . $order->invoice_number . ' berhasil diubah menjadi: ' . $order->status);
    }
}
