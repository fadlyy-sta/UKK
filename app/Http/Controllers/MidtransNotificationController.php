<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Controller ini khusus menangani webhook/callback dari sistem pembayaran Midtrans.
 * Webhook adalah pesan otomatis dari Midtrans ke sistem kita ketika ada perubahan status pembayaran (misal: dari pending menjadi sukses).
 */
class MidtransNotificationController extends Controller
{
    /**
     * Menerima dan memproses notifikasi dari Midtrans.
     * 
     * Alur Kerja (Payment Flow):
     * 1. Pelanggan melakukan pembayaran melalui Midtrans.
     * 2. Midtrans mengirimkan notifikasi ke fungsi ini secara otomatis di balik layar.
     * 3. Sistem memverifikasi keamanan pesan (Signature Key) untuk mencegah kecurangan.
     * 4. Sistem mencari pesanan yang sesuai berdasarkan Order ID (Invoice Number).
     * 5. Sistem memastikan jumlah pembayaran (Gross Amount) cocok dengan total tagihan pesanan.
     * 6. Sistem mengubah status pesanan (misal: menjadi 'Diproses' jika sukses, atau 'Dibatalkan' jika kadaluarsa).
     */
    public function handle(Request $request)
    {
        $payload = $request->all();
        Log::info('Midtrans Webhook Received: ', $payload);

        $orderId         = $payload['order_id'] ?? null;
        $statusCode      = $payload['status_code'] ?? null;
        $grossAmount     = $payload['gross_amount'] ?? null;
        $signatureKey    = $payload['signature_key'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus     = $payload['fraud_status'] ?? null;
        $paymentType     = $payload['payment_type'] ?? 'midtrans';
        $transactionId   = $payload['transaction_id'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
            return response()->json(['message' => 'Invalid notification payload'], 400);
        }

        // 1. Signature Verification (Security Guard)
        if (!MidtransService::verifySignatureKey($orderId, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning('Midtrans Webhook Invalid Signature Key for Order: ' . $orderId);
            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        // 2. Find Order in Database (Two-way mapping between sanitized order_id and original invoice_number)
        $order = Order::where('invoice_number', $orderId)->first();

        if (!$order) {
            // Try replacing hyphens back with slashes (e.g. INV-KK-20260821-0001 -> INV/KK/20260821/0001)
            $originalInvoice = str_replace('-', '/', $orderId);
            $order = Order::where('invoice_number', $originalInvoice)->first();
        }

        if (!$order) {
            // Match against any order whose sanitized invoice_number equals $orderId
            $order = Order::all()->first(function ($o) use ($orderId) {
                return MidtransService::getSanitizedOrderId($o->invoice_number) === $orderId;
            });
        }

        if (!$order) {
            Log::warning('Midtrans Webhook Order Not Found: ' . $orderId);
            return response()->json(['message' => 'Order not found'], 404);
        }

        // 3. Verify Gross Amount Matches Backend Order Total
        if ((int) round($order->grand_total) !== (int) round((float) $grossAmount)) {
            Log::warning('Midtrans Webhook Gross Amount Mismatch for Order ' . $orderId . ': Expected ' . $order->grand_total . ', got ' . $grossAmount);
            return response()->json(['message' => 'Gross amount mismatch'], 400);
        }

        DB::beginTransaction();
        try {
            $paymentStatus = 'pending';
            $orderStatus   = $order->status;

            if ($transactionStatus === 'capture') {
                if ($fraudStatus === 'challenge') {
                    $paymentStatus = 'pending';
                    $orderStatus   = 'Menunggu Pembayaran';
                } else if ($fraudStatus === 'accept') {
                    $paymentStatus = 'paid';
                    $orderStatus   = 'Diproses';
                }
            } else if ($transactionStatus === 'settlement') {
                $paymentStatus = 'paid';
                $orderStatus   = 'Diproses';
            } else if ($transactionStatus === 'pending') {
                $paymentStatus = 'pending';
                $orderStatus   = 'Menunggu Pembayaran';
            } else if (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
                $paymentStatus = 'failed';
                $orderStatus   = 'Dibatalkan';
            } else if ($transactionStatus === 'refund') {
                $paymentStatus = 'refunded';
            }

            // Update Payment Record
            $methodName = 'Midtrans (' . strtoupper(str_replace('_', ' ', $paymentType)) . ')';

            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method' => $methodName,
                    'transaction_id' => $transactionId,
                    'payment_type'   => $paymentType,
                    'payment_status' => $paymentStatus,
                    'amount'         => $order->grand_total,
                    'paid_at'        => ($paymentStatus === 'paid') ? Carbon::now() : null,
                    'notes'          => 'Midtrans Status: ' . $transactionStatus . ' | Type: ' . $paymentType,
                ]
            );

            // Update Order Record
            $orderUpdate = [
                'status'         => $orderStatus,
                'payment_method' => $methodName,
            ];

            if ($paymentStatus === 'paid') {
                $orderUpdate['paid_at'] = Carbon::now();
            }

            $order->update($orderUpdate);

            DB::commit();

            Log::info("Order {$order->invoice_number} status updated to {$orderStatus} via Midtrans Webhook.");
            return response()->json(['message' => 'Notification processed successfully']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to process Midtrans notification for order {$orderId}: " . $e->getMessage());
            return response()->json(['message' => 'Error processing notification'], 500);
        }
    }
}
