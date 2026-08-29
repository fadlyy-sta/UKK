<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class MidtransService
{
    /**
     * Initialize Midtrans Configuration from backend config
     */
    public static function initConfig(): void
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Convert database invoice number (e.g., INV/KK/20260821/0001) into a Midtrans-safe order_id
     * containing ONLY alphanumeric characters, hyphens, underscores, tildes, and dots.
     */
    public static function getSanitizedOrderId(string $invoiceNumber): string
    {
        $sanitized = preg_replace('/[^a-zA-Z0-9\-\_\~\.]/', '-', $invoiceNumber);
        return preg_replace('/\-+/', '-', $sanitized);
    }

    /**
     * Create Midtrans Snap Token for an Order safely on the Backend
     */
    public static function createSnapToken(Order $order): string
    {
        self::initConfig();

        // Check if Snap Token already exists and is stored
        if ($order->snap_token) {
            return $order->snap_token;
        }

        // Calculate item details strictly from verified backend order
        $itemDetails = [];

        foreach ($order->orderItems as $item) {
            $itemDetails[] = [
                'id'       => (string) $item->product_id,
                'price'    => (int) round($item->price),
                'quantity' => (int) $item->quantity,
                'name'     => mb_substr($item->product_name, 0, 50),
            ];
        }

        // Add Distance Shipping Cost as an Item if > 0
        if ($order->shipping_cost > 0) {
            $itemDetails[] = [
                'id'       => 'SHIPPING-COST',
                'price'    => (int) round($order->shipping_cost),
                'quantity' => 1,
                'name'     => 'Ongkos Kirim (Jarak Toko)',
            ];
        }

        // Add Discount if any
        if ($order->discount_total > 0) {
            $itemDetails[] = [
                'id'       => 'DISCOUNT',
                'price'    => - (int) round($order->discount_total),
                'quantity' => 1,
                'name'     => 'Diskon Pembelian',
            ];
        }

        $customerDetails = [
            'first_name' => $order->recipient_name,
            'email'      => $order->user->email ?? 'customer@klikkartini.com',
            'phone'      => $order->recipient_phone,
            'billing_address' => [
                'first_name' => $order->recipient_name,
                'phone'      => $order->recipient_phone,
                'address'    => $order->full_address,
            ],
            'shipping_address' => [
                'first_name' => $order->recipient_name,
                'phone'      => $order->recipient_phone,
                'address'    => $order->full_address,
            ],
        ];

        // Sanitize Order ID for Midtrans compliance
        $midtransOrderId = self::getSanitizedOrderId($order->invoice_number);

        $params = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => (int) round($order->grand_total),
            ],
            'item_details'     => $itemDetails,
            'customer_details' => $customerDetails,
            'callbacks'        => [
                'finish' => route('orders.show', $order->id),
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);
            return $snapToken;
        } catch (\Exception $e) {
            Log::error('Midtrans Snap Token Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Query Midtrans Transaction Status API and update Order & Payment records in Database
     */
    public static function checkAndUpdateStatus(Order $order): bool
    {
        self::initConfig();

        if (in_array($order->status, ['Selesai', 'Dibatalkan'])) {
            return false;
        }

        $midtransOrderId = self::getSanitizedOrderId($order->invoice_number);

        try {
            $statusObj = Transaction::status($midtransOrderId);

            if (!$statusObj) {
                return false;
            }

            // Convert response object or array
            $statusData = is_object($statusObj) ? get_object_vars($statusObj) : (array) $statusObj;

            $transactionStatus = $statusData['transaction_status'] ?? null;
            $fraudStatus       = $statusData['fraud_status'] ?? null;
            $paymentType       = $statusData['payment_type'] ?? 'midtrans';
            $transactionId     = $statusData['transaction_id'] ?? null;
            $grossAmount       = $statusData['gross_amount'] ?? $order->grand_total;

            if (!$transactionStatus) {
                return false;
            }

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

            $methodName = 'Midtrans (' . strtoupper(str_replace('_', ' ', $paymentType)) . ')';

            // Update Payment Record
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method' => $methodName,
                    'transaction_id' => $transactionId,
                    'payment_type'   => $paymentType,
                    'payment_status' => $paymentStatus,
                    'amount'         => $grossAmount,
                    'paid_at'        => ($paymentStatus === 'paid') ? Carbon::now() : null,
                    'notes'          => 'Midtrans Status: ' . $transactionStatus . ' | Type: ' . $paymentType,
                ]
            );

            // Update Order Record
            $orderUpdate = [
                'status'         => $orderStatus,
                'payment_method' => $methodName,
            ];

            if ($paymentStatus === 'paid' && !$order->paid_at) {
                $orderUpdate['paid_at'] = Carbon::now();
            }

            $order->update($orderUpdate);

            Log::info("Midtrans Status Check API updated order {$order->invoice_number} to {$orderStatus}.");
            return true;

        } catch (\Exception $e) {
            Log::info("Midtrans status check info for order {$order->invoice_number}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verify Midtrans Signature Key for HTTP Notification Webhook
     */
    public static function verifySignatureKey(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = config('midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expectedSignature, $signatureKey);
    }
}
