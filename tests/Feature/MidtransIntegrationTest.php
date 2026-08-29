<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MidtransIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sanitizes_slashes_in_midtrans_order_id(): void
    {
        $invoice = 'INV/KK/20260824/12345';
        $sanitized = MidtransService::getSanitizedOrderId($invoice);

        $this->assertEquals('INV-KK-20260824-12345', $sanitized);
        $this->assertStringNotContainsString('/', $sanitized);
    }

    public function test_verifies_signature_key_for_notification(): void
    {
        $serverKey  = config('midtrans.server_key');
        $orderId    = 'INV-KK-20260824-12345';
        $statusCode = '200';
        $grossAmount = '65000.00';

        $expectedSig = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        $this->assertTrue(
            MidtransService::verifySignatureKey($orderId, $statusCode, $grossAmount, $expectedSig)
        );
    }

    public function test_webhook_updates_order_and_payment_status_on_settlement(): void
    {
        $user = User::create([
            'name'     => 'Customer Test',
            'email'    => 'customer@test.com',
            'password' => bcrypt('password'),
            'role'     => 'user',
        ]);

        $order = Order::create([
            'user_id'         => $user->id,
            'invoice_number'  => 'INV/KK/20260824/99999',
            'recipient_name'  => 'Customer Test',
            'recipient_phone' => '081234567890',
            'full_address'    => 'Jl. Test No. 1',
            'payment_method'  => 'Midtrans Snap',
            'subtotal'        => 65000,
            'shipping_cost'   => 0,
            'grand_total'     => 65000,
            'status'          => 'Menunggu Pembayaran',
        ]);

        $serverKey = config('midtrans.server_key');
        $sanitizedOrderId = 'INV-KK-20260824-99999';
        $statusCode = '200';
        $grossAmount = '65000.00';
        $sigKey = hash('sha512', $sanitizedOrderId . $statusCode . $grossAmount . $serverKey);

        $payload = [
            'order_id'           => $sanitizedOrderId,
            'status_code'        => $statusCode,
            'gross_amount'       => $grossAmount,
            'signature_key'      => $sigKey,
            'transaction_status' => 'settlement',
            'payment_type'       => 'gopay',
            'transaction_id'     => 'TRX-123456',
        ];

        $response = $this->postJson(route('midtrans.notification'), $payload);

        $response->assertStatus(200);

        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => 'Diproses',
        ]);

        $this->assertDatabaseHas('payments', [
            'order_id'       => $order->id,
            'payment_status' => 'paid',
            'transaction_id' => 'TRX-123456',
        ]);
    }
}
