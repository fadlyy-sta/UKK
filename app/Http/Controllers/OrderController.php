<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Order::where('user_id', $user->id)->with(['orderItems.product.primaryImage', 'payment']);

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $order->load(['orderItems.product.primaryImage', 'payment', 'address']);

        return view('orders.show', compact('order'));
    }

    public function uploadPaymentProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'proof_of_payment' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'proof_of_payment.required' => 'Bukti transfer wajib diunggah.',
            'proof_of_payment.image'    => 'File harus berupa gambar.',
            'proof_of_payment.max'      => 'Ukuran foto maksimal 3MB.',
        ]);

        $path = $request->file('proof_of_payment')->store('payments', 'public');

        if ($order->payment) {
            $order->payment->update([
                'proof_of_payment' => Storage::url($path),
                'payment_status'   => 'pending',
                'paid_at'          => now(),
            ]);
        } else {
            Payment::create([
                'order_id'         => $order->id,
                'payment_method'   => $order->payment_method,
                'payment_status'   => 'pending',
                'proof_of_payment' => Storage::url($path),
                'amount'           => $order->grand_total,
                'paid_at'          => now(),
            ]);
        }

        $order->update(['status' => 'Diproses']);

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah! Pesanan Anda sedang diproses oleh admin.');
    }
}
