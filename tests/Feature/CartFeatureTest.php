<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPackaging;
use App\Models\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class CartFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleProduct(array $attributes = []): Product
    {
        $category = Category::create([
            'name' => 'Sembako',
            'slug' => 'sembako',
        ]);

        return Product::create(array_merge([
            'category_id'      => $category->id,
            'name'             => 'Indomie Rendang',
            'slug'             => 'indomie-rendang',
            'price'            => 3000,
            'discount_percent' => 0,
            'discount_price'   => 0,
            'stock'            => 100,
            'weight_grams'     => 85,
            'status'           => 'active',
            'expired_at'       => Carbon::now()->addYear(),
        ], $attributes));
    }

    public function test_user_can_add_product_to_cart(): void
    {
        $product = $this->createSampleProduct();

        $response = $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity'   => 2,
        ]);

        $response->assertRedirect(route('cart.index'));
        $this->assertDatabaseHas('cart_items', [
            'product_id'  => $product->id,
            'quantity'    => 2,
            'unit_price'  => 3000,
            'total_price' => 6000,
        ]);
    }

    public function test_user_can_add_product_with_packaging_variant(): void
    {
        $product = $this->createSampleProduct();

        $packaging = ProductPackaging::create([
            'product_id'     => $product->id,
            'name'           => '1 Dus (40 Pcs)',
            'price'          => 110000,
            'multiplier_qty' => 40,
            'is_default'     => false,
        ]);

        $response = $this->post(route('cart.add'), [
            'product_id'           => $product->id,
            'product_packaging_id' => $packaging->id,
            'quantity'             => 1,
        ]);

        $response->assertRedirect(route('cart.index'));
        $this->assertDatabaseHas('cart_items', [
            'product_id'           => $product->id,
            'product_packaging_id' => $packaging->id,
            'packaging_name'       => '1 Dus (40 Pcs)',
            'quantity'             => 1,
            'unit_price'           => 110000,
            'total_price'          => 110000,
        ]);
    }

    public function test_cannot_add_expired_product_to_cart(): void
    {
        $expiredProduct = $this->createSampleProduct([
            'expired_at' => Carbon::now()->subDays(5),
        ]);

        $response = $this->post(route('cart.add'), [
            'product_id' => $expiredProduct->id,
            'quantity'   => 1,
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('cart_items', [
            'product_id' => $expiredProduct->id,
        ]);
    }

    public function test_cannot_exceed_available_product_stock(): void
    {
        $product = $this->createSampleProduct(['stock' => 5]);

        $response = $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity'   => 10,
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('cart_items', [
            'product_id' => $product->id,
        ]);
    }
}
