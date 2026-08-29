<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class CheckoutFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function setupUserAndCart(): array
    {
        $user = User::create([
            'name'     => 'Customer Test',
            'email'    => 'customer@test.com',
            'password' => bcrypt('password'),
            'phone'    => '081234567890',
            'role'     => 'user',
        ]);

        $category = Category::create(['name' => 'Sembako', 'slug' => 'sembako']);
        $product = Product::create([
            'category_id'      => $category->id,
            'name'             => 'Beras C4 5kg',
            'slug'             => 'beras-c4-5kg',
            'price'            => 65000,
            'discount_percent' => 0,
            'discount_price'   => 0,
            'stock'            => 50,
            'weight_grams'     => 5000,
            'status'           => 'active',
            'expired_at'       => Carbon::now()->addYear(),
        ]);

        $cart = Cart::create(['user_id' => $user->id, 'total_price' => 65000]);
        $cartItem = CartItem::create([
            'cart_id'     => $cart->id,
            'product_id'  => $product->id,
            'quantity'    => 1,
            'unit_price'  => 65000,
            'total_price' => 65000,
        ]);

        return [$user, $product, $cart];
    }

    public function test_pickup_checkout_creates_order_with_zero_shipping_cost(): void
    {
        [$user, $product, $cart] = $this->setupUserAndCart();

        $response = $this->actingAs($user)->post(route('checkout.process'), [
            'recipient_name'  => 'Customer Test',
            'recipient_phone' => '081234567890',
            'notes'           => 'Diambil jam 16.00 WIB',
        ]);

        $this->assertDatabaseHas('orders', [
            'user_id'          => $user->id,
            'recipient_name'   => 'Customer Test',
            'status'           => 'Menunggu Pembayaran',
            'fulfillment_type' => 'pickup',
            'subtotal'         => 65000,
            'shipping_cost'    => 0,
            'grand_total'      => 65000,
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id'   => $product->id,
            'product_name' => 'Beras C4 5kg',
            'quantity'     => 1,
            'subtotal'     => 65000,
        ]);

        // Stock decreased from 50 to 49
        $this->assertDatabaseHas('products', [
            'id'    => $product->id,
            'stock' => 49,
        ]);

        // Cart items cleared after checkout
        $this->assertDatabaseMissing('cart_items', [
            'cart_id' => $cart->id,
        ]);
    }
}
