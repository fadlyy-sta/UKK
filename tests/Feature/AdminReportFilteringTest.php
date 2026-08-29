<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class AdminReportFilteringTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 8, 24, 12, 0, 0, 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createAdminUser(): User
    {
        return User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@test.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);
    }

    public function test_daily_report_filters_today_transactions_only(): void
    {
        $admin = $this->createAdminUser();
        $user  = User::create(['name' => 'User', 'email' => 'user@test.com', 'password' => bcrypt('password'), 'role' => 'user']);

        // Today order
        $todayOrder = Order::create([
            'user_id'         => $user->id,
            'invoice_number'  => 'INV/KK/20260824/11111',
            'recipient_name'  => 'Customer Test',
            'recipient_phone' => '081234567890',
            'full_address'    => 'Jl. Test No. 1',
            'payment_method'  => 'Midtrans Snap',
            'subtotal'        => 50000,
            'shipping_cost'   => 0,
            'grand_total'     => 50000,
            'status'          => 'Diproses',
        ]);

        // Yesterday order (2 days ago)
        $oldOrder = Order::create([
            'user_id'         => $user->id,
            'invoice_number'  => 'INV/KK/20260822/22222',
            'recipient_name'  => 'Customer Test',
            'recipient_phone' => '081234567890',
            'full_address'    => 'Jl. Test No. 1',
            'payment_method'  => 'Midtrans Snap',
            'subtotal'        => 80000,
            'shipping_cost'   => 0,
            'grand_total'     => 80000,
            'status'          => 'Diproses',
        ]);
        $oldOrder->created_at = Carbon::now('Asia/Jakarta')->subDays(2);
        $oldOrder->save();

        $response = $this->actingAs($admin)->get(route('admin.reports.index', ['period' => 'daily']));

        $response->assertStatus(200);
        $response->assertViewHas('totalTransactions', 1);
        $response->assertViewHas('totalRevenue', 50000);
    }

    public function test_report_excludes_cancelled_orders_from_revenue(): void
    {
        $admin = $this->createAdminUser();
        $user  = User::create(['name' => 'User', 'email' => 'user2@test.com', 'password' => bcrypt('password'), 'role' => 'user']);

        // Cancelled order today
        Order::create([
            'user_id'         => $user->id,
            'invoice_number'  => 'INV/KK/20260824/33333',
            'recipient_name'  => 'Customer Test',
            'recipient_phone' => '081234567890',
            'full_address'    => 'Jl. Test No. 1',
            'payment_method'  => 'Midtrans Snap',
            'subtotal'        => 100000,
            'shipping_cost'   => 0,
            'grand_total'     => 100000,
            'status'          => 'Dibatalkan',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reports.index', ['period' => 'daily']));

        $response->assertStatus(200);
        $response->assertViewHas('totalTransactions', 0);
        $response->assertViewHas('totalRevenue', 0);
    }
}
