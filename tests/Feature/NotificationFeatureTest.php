<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Notifications\OrderReadyForPickupNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

class NotificationFeatureTest extends TestCase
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

    public function test_admin_updating_status_to_siap_diambil_sends_notification(): void
    {
        Notification::fake();

        $admin = $this->createAdminUser();
        $user  = User::create(['name' => 'User', 'email' => 'user@test.com', 'password' => bcrypt('password'), 'role' => 'user']);

        $order = Order::create([
            'user_id'         => $user->id,
            'invoice_number'  => 'INV/KK/20260824/55555',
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

        Notification::assertSentTo(
            [$user],
            OrderReadyForPickupNotification::class,
            function ($notification) use ($order) {
                return $notification->order->id === $order->id;
            }
        );
    }

    public function test_user_can_view_and_read_notifications(): void
    {
        $user = User::create(['name' => 'User', 'email' => 'user2@test.com', 'password' => bcrypt('password'), 'role' => 'user']);

        $order = Order::create([
            'user_id'         => $user->id,
            'invoice_number'  => 'INV/KK/20260824/66666',
            'recipient_name'  => 'Customer Test',
            'recipient_phone' => '081234567890',
            'full_address'    => 'Genuk Semarang',
            'payment_method'  => 'Midtrans Snap',
            'subtotal'        => 50000,
            'shipping_cost'   => 0,
            'grand_total'     => 50000,
            'status'          => 'Diproses',
        ]);

        $user->notify(new OrderReadyForPickupNotification($order));

        $this->assertEquals(1, $user->unreadNotifications->count());

        $notificationId = $user->unreadNotifications->first()->id;

        $response = $this->actingAs($user)->get(route('notifications.read', $notificationId));

        $response->assertRedirect(route('orders.show', $order->id));

        $user->refresh();
        $this->assertEquals(0, $user->unreadNotifications->count());
    }
}
