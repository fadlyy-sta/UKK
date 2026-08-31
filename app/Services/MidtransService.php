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
     * Menginisialisasi pengaturan Midtrans dari file konfigurasi.
     * Midtrans adalah layanan payment gateway (gerbang pembayaran) yang memungkinkan
     * aplikasi kita menerima berbagai macam metode pembayaran seperti transfer bank, e-wallet, kartu kredit, dll.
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
     * Menyesuaikan format nomor invoice menjadi ID Pesanan (Order ID) yang diterima oleh Midtrans.
     * Midtrans memiliki aturan ketat mengenai karakter apa saja yang boleh digunakan sebagai Order ID.
     */
    public static function getSanitizedOrderId(string $invoiceNumber): string
    {
        $sanitized = preg_replace('/[^a-zA-Z0-9\-\_\~\.]/', '-', $invoiceNumber);
        return preg_replace('/\-+/', '-', $sanitized);
    }

    /**
     * Membuat Snap Token dari Midtrans untuk sebuah pesanan.
     * 
     * Alur Pembayaran Lengkap:
     * 1. Pembeli melakukan checkout di aplikasi.
     * 2. Aplikasi memanggil fungsi ini untuk mengumpulkan data pesanan (total harga, rincian produk, data pembeli).
     * 3. Aplikasi mengirimkan data tersebut ke server Midtrans.
     * 4. Midtrans membalas dengan sebuah 'Snap Token'.
     * 5. Snap Token ini digunakan oleh tampilan aplikasi (frontend) untuk memunculkan pop-up pembayaran Midtrans.
     * 6. Pembeli melakukan pembayaran melalui pop-up tersebut.
     */
    public static function createSnapToken(Order $order): string
    {
        self::initConfig();

        // Jika Snap Token sudah pernah dibuat sebelumnya, gunakan token yang ada
        if ($order->snap_token) {
            return $order->snap_token;
        }

        // Menyiapkan rincian barang yang dibeli (Item Details) untuk dikirim ke Midtrans.
        // Data ini akan muncul pada rincian transaksi di halaman pembayaran.
        $itemDetails = [];

        foreach ($order->orderItems as $item) {
            $itemDetails[] = [
                'id'       => (string) $item->product_id,
                'price'    => (int) round($item->price),
                'quantity' => (int) $item->quantity,
                'name'     => mb_substr($item->product_name, 0, 50),
            ];
        }

        // Menambahkan biaya ongkos kirim ke dalam rincian pembayaran jika ada
        if ($order->shipping_cost > 0) {
            $itemDetails[] = [
                'id'       => 'SHIPPING-COST',
                'price'    => (int) round($order->shipping_cost),
                'quantity' => 1,
                'name'     => 'Ongkos Kirim (Jarak Toko)',
            ];
        }

        // Mengurangi total pembayaran dengan diskon jika ada
        if ($order->discount_total > 0) {
            $itemDetails[] = [
                'id'       => 'DISCOUNT',
                'price'    => - (int) round($order->discount_total),
                'quantity' => 1,
                'name'     => 'Diskon Pembelian',
            ];
        }

        // Menyiapkan data informasi pelanggan (pembeli) untuk pencatatan di Midtrans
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

        // Membersihkan format ID Pesanan agar sesuai dengan aturan Midtrans
        $midtransOrderId = self::getSanitizedOrderId($order->invoice_number);

        // Menggabungkan seluruh data persiapan transaksi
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
            // Meminta Snap Token ke API Midtrans lalu menyimpannya di database
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);
            return $snapToken;
        } catch (\Exception $e) {
            Log::error('Midtrans Snap Token Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Memeriksa dan memperbarui status transaksi pembayaran.
     * 
     * Cara kerja Notifikasi / Callback (Webhook):
     * Saat pembeli berhasil atau gagal melakukan pembayaran, Midtrans akan diam-diam menghubungi 
     * aplikasi kita di balik layar (Webhook) untuk memberitahukan status terbarunya.
     * Fungsi ini bertugas memvalidasi informasi dari Midtrans dan mengubah status pesanan di database kita 
     * (contohnya dari "Menunggu Pembayaran" menjadi "Diproses").
     */
    public static function checkAndUpdateStatus(Order $order): bool
    {
        self::initConfig();

        if (in_array($order->status, ['Selesai', 'Dibatalkan'])) {
            return false;
        }

        $midtransOrderId = self::getSanitizedOrderId($order->invoice_number);

        try {
            // Meminta status transaksi terbaru langsung dari server Midtrans untuk keamanan
            $statusObj = Transaction::status($midtransOrderId);

            if (!$statusObj) {
                return false;
            }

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

            // Menerjemahkan status dari Midtrans ke dalam status sistem aplikasi kita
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

            // Memperbarui atau mencatat data pembayaran di database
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

            // Memperbarui status pesanan utama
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
     * Memverifikasi keaslian notifikasi dari Midtrans menggunakan Signature Key.
     * Ini memastikan bahwa notifikasi yang masuk benar-benar berasal dari Midtrans, 
     * bukan dari pihak tidak bertanggung jawab yang mencoba memalsukan pembayaran.
     */
    public static function verifySignatureKey(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = config('midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expectedSignature, $signatureKey);
    }
}
