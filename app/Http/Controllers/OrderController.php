<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * Controller ini mengatur riwayat pesanan dan detail pesanan milik pelanggan.
 * Termasuk fitur konfirmasi penerimaan barang dan fungsi upload bukti pembayaran (jika transfer manual).
 */
class OrderController extends Controller
{
    /**
     * Menampilkan halaman daftar riwayat pesanan milik pengguna yang sedang login.
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['orderItems.product.primaryImage'])
            ->latest()
            ->paginate(10);

        // Check and update status for any pending orders on the list
        foreach ($orders as $ord) {
            if (in_array($ord->status, ['Menunggu Pembayaran', 'Pending'])) {
                MidtransService::checkAndUpdateStatus($ord);
            }
        }

        return view('orders.index', compact('orders'));
    }

    /**
     * Menampilkan halaman detail dari satu pesanan spesifik.
     * Jika pembayaran menggunakan Midtrans dan statusnya belum dibayar, 
     * sistem akan otomatis membuat 'Snap Token' agar tombol bayar bisa ditekan.
     */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        // 1. Query Midtrans API to check if payment status has changed in Sandbox
        if (in_array($order->status, ['Menunggu Pembayaran', 'Pending'])) {
            MidtransService::checkAndUpdateStatus($order);
            $order->refresh();
        }

        $order->load(['orderItems.product.primaryImage', 'orderItems.packaging', 'payment']);

        // 2. Auto generate Snap Token for pending orders if using Midtrans
        $snapToken = null;
        if (in_array($order->status, ['Menunggu Pembayaran', 'Pending'])) {
            try {
                $snapToken = MidtransService::createSnapToken($order);
            } catch (\Exception $e) {
                Log::warning("Failed to auto-generate Snap Token for order {$order->id}: " . $e->getMessage());
            }
        }

        return view('orders.show', compact('order', 'snapToken'));
    }

    /**
     * Endpoint to fetch or create Midtrans Snap Token for frontend Snap.js
     */
    public function getSnapToken(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        try {
            $snapToken = MidtransService::createSnapToken($order);
            return response()->json([
                'status'     => 'success',
                'snap_token' => $snapToken,
                'client_key' => config('midtrans.client_key'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memproses token pembayaran Midtrans: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function uploadPaymentProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'payment_proof'  => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'bank_name'      => ['required', 'string', 'max:100'],
            'sender_name'    => ['required', 'string', 'max:100'],
            'transfer_amount'=> ['required', 'numeric', 'min:1'],
        ], [
            'payment_proof.required' => 'File bukti pembayaran wajib diunggah.',
            'payment_proof.image'    => 'File bukti pembayaran harus berupa gambar (JPG, PNG, WEBP).',
            'payment_proof.max'      => 'Ukuran file bukti pembayaran maksimal 2MB.',
        ]);

        DB::beginTransaction();
        try {
            $path = $request->file('payment_proof')->store('payments', 'public');
            $proofUrl = Storage::url($path);

            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method'   => $order->payment_method ?? 'Transfer Bank Manual',
                    'payment_status'   => 'pending',
                    'proof_of_payment' => $proofUrl,
                    'amount'           => $order->grand_total, // Always use total from verified database order
                    'notes'            => 'Bank: ' . $request->bank_name . ' | Pengirim: ' . $request->sender_name,
                ]
            );

            $order->update(['status' => 'Diproses']);

            DB::commit();

            return redirect()->route('orders.show', $order->id)->with('success', 'Bukti pembayaran berhasil diunggah! Status pesanan kini: Diproses Admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengunggah bukti pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Fungsi bagi pengguna untuk mengkonfirmasi bahwa barang pesanan sudah mereka terima.
     * Keamanan (FITUR 1): Hanya bisa diklik JIKA status pesanan dari toko/admin sudah diubah menjadi "Sudah Tiba".
     */
    public function confirmReceived(Order $order)
    {
        // Backend Security Authorization Guard: User must own the order
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengkonfirmasi pesanan ini.');
        }

        // Status Guard
        if ($order->status === 'Selesai') {
            return back()->with('info', 'Pesanan ini sudah dikonfirmasi selesai sebelumnya.');
        }

        if ($order->status === 'Dibatalkan') {
            return back()->with('error', 'Pesanan yang telah dibatalkan tidak dapat dikonfirmasi.');
        }

        // FITUR 1 BACKEND SECURITY GUARD: Must be 'Sudah Tiba'
        if ($order->status !== 'Sudah Tiba') {
            return back()->with('error', 'Pesanan hanya dapat dikonfirmasi diterima setelah status pesanan diubah oleh toko menjadi "Sudah Tiba". Status Anda saat ini: ' . $order->status);
        }

        $order->update([
            'status'      => 'Selesai',
            'received_at' => Carbon::now(),
            'paid_at'     => $order->paid_at ?? Carbon::now(),
        ]);

        return redirect()->route('orders.show', $order->id)->with('success', 'Terima kasih! Pesanan Anda #' . $order->invoice_number . ' telah dikonfirmasi selesai diterima.');
    }
}
