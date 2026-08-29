<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Helpers\Helper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Order;

class HelperTest extends TestCase
{
    use RefreshDatabase;

    public function test_rp_formats_number_to_indonesian_rupiah(): void
    {
        $this->assertEquals('Rp 50.000', Helper::rp(50000));
        $this->assertEquals('Rp 1.250.000', Helper::rp(1250000));
        $this->assertEquals('Rp 0', Helper::rp(0));
    }

    public function test_tgl_indo_formats_date_correctly(): void
    {
        $formatted = Helper::tgl_indo('2026-08-24');
        $this->assertStringContainsString('24', $formatted);
        $this->assertStringContainsString('2026', $formatted);
    }

    public function test_order_status_badge_returns_valid_html(): void
    {
        $badge = Helper::orderStatusBadge('Sudah Tiba');
        $this->assertStringContainsString('SUDAH TIBA', $badge);
        $this->assertStringContainsString('badge bg-primary', $badge);

        $badgeSelesai = Helper::orderStatusBadge('Selesai');
        $this->assertStringContainsString('PESANAN SELESAI', $badgeSelesai);
    }

    public function test_order_status_description_returns_readable_text(): void
    {
        $desc = Helper::orderStatusDescription('Sudah Tiba');
        $this->assertEquals('Pesanan Anda telah tiba. Silakan konfirmasi setelah Anda menerima barang.', $desc);
    }

    public function test_generate_invoice_number_creates_unique_formatted_string(): void
    {
        $inv1 = Helper::generateInvoiceNumber();
        $inv2 = Helper::generateInvoiceNumber();

        $this->assertStringStartsWith('INV/KK/', $inv1);
        $this->assertNotEquals($inv1, $inv2);
    }
}
