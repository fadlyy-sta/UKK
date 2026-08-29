<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\ShippingService;
use App\Models\Address;

class ShippingServiceTest extends TestCase
{
    public function test_pickup_only_shipping_info_returns_zero_cost(): void
    {
        $address = new Address([
            'latitude'     => -6.954000,
            'longitude'    => 110.478000,
            'full_address' => 'Jl. Gebangsari Genuk Semarang',
        ]);

        $info = ShippingService::calculateShippingInfo($address, 75000);

        $this->assertTrue($info['valid']);
        $this->assertTrue($info['is_free_shipping']);
        $this->assertEquals(0, $info['shipping_cost']);
        $this->assertEquals(75000, $info['grand_total']);
        $this->assertEquals('Ambil di Toko', $info['formatted_distance']);
    }
}
