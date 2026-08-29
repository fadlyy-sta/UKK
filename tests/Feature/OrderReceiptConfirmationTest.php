<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderReceiptConfirmationTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(): User
    {
        return User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@test.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);
    }

    public function test_admin_can_mark_order_as_siap_diambil(): void
    {
        $admin = $this->createAdminUser();
        $user  = User::create(['name' => 'User', 'email' => 'user@test.com', 'password' => bcrypt('password'), 'role' => 'user']);

        $order = Order::create([
            'user_id'         => $user->id,
            'invoice_number'  => 'INV/KK/20260824/77777',
            'recipient_name'  => 'Customer Test',
            'recipient_phone' => '081234567890',
            'full_address'    => 'Genuk Semarang',
            'payment_method'  => 'Midtrans Snap',
            'subtotal'        => 50000,
            'shipping_cost'   => 0,
            'grand_total'     => 50000,
            'status'          => 'Diproses',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.orders.updateStatus', $order->id), [
            'status' => 'Siap Diambil',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => 'Siap Diambil',
        ]);
    }

    public function test_admin_can_mark_order_as_sudah_diambil(): void
    {
        $admin = $this->createAdminUser();
        $user  = User::create(['name' => 'User', 'email' => 'user@test.com', 'password' => bcrypt('password'), 'role' => 'user']);

        $order = Order::create([
            'user_id'         => $user->id,
            'invoice_number'  => 'INV/KK/20260824/88888',
            'recipient_name'  => 'Customer Test',
            'recipient_phone' => '081234567890',
            'full_address'    => 'Genuk Semarang',
            'payment_method'  => 'Midtrans Snap',
            'subtotal'        => 50000,
            'shipping_cost'   => 0,
            'grand_total'     => 50000,
            'status'          => 'Siap Diambil',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.orders.updateStatus', $order->id), [
            'status' => 'Sudah Diambil',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => 'Sudah Diambil',
        ]);
    }
}
