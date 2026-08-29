<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WishlistFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(['slug' => 'sembako'], ['name' => 'Sembako']);
        return Product::create(array_merge([
            'category_id'      => $category->id,
            'name'             => 'Minyak Goreng Kita 1L',
            'slug'             => 'minyak-goreng-kita-1l-' . uniqid(),
            'price'            => 18000,
            'discount_percent' => 0,
            'discount_price'   => 0,
            'stock'            => 50,
            'weight_grams'     => 1000,
            'description'      => 'Minyak goreng segar',
            'is_featured'      => true,
            'is_promo'         => false,
            'status'           => 'active',
            'expired_at'       => null,
        ], $attributes));
    }

    public function test_user_can_add_and_toggle_product_in_wishlist(): void
    {
        $user = User::create(['name' => 'User A', 'email' => 'usera@test.com', 'password' => bcrypt('password'), 'role' => 'user']);
        $product = $this->createProduct();

        // 1. Toggle Add to wishlist
        $response = $this->actingAs($user)->post(route('wishlist.toggle', $product->id));
        $response->assertRedirect();
        $this->assertTrue($user->hasInWishlist($product->id));
        $this->assertEquals(1, $user->wishlists()->count());

        // 2. Toggle Remove from wishlist
        $response2 = $this->actingAs($user)->post(route('wishlist.toggle', $product->id));
        $response2->assertRedirect();
        $this->assertFalse($user->hasInWishlist($product->id));
        $this->assertEquals(0, $user->wishlists()->count());
    }

    public function test_guest_is_redirected_to_login_when_toggling_wishlist(): void
    {
        $product = $this->createProduct();

        $response = $this->post(route('wishlist.toggle', $product->id));
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', 'Silakan login terlebih dahulu untuk menambahkan produk ke favorit.');
    }

    public function test_user_b_cannot_view_user_a_wishlist(): void
    {
        $userA = User::create(['name' => 'User A', 'email' => 'usera2@test.com', 'password' => bcrypt('password'), 'role' => 'user']);
        $userB = User::create(['name' => 'User B', 'email' => 'userb2@test.com', 'password' => bcrypt('password'), 'role' => 'user']);
        $product = $this->createProduct();

        Wishlist::create(['user_id' => $userA->id, 'product_id' => $product->id]);

        $response = $this->actingAs($userB)->get(route('wishlist.index'));
        $response->assertStatus(200);
        $response->assertDontSee($product->name);
        $response->assertSee('Belum Ada Produk Favorit');
    }

    public function test_user_can_add_to_cart_from_wishlist_and_wishlist_remains(): void
    {
        $user = User::create(['name' => 'User A', 'email' => 'usera3@test.com', 'password' => bcrypt('password'), 'role' => 'user']);
        $product = $this->createProduct();

        Wishlist::create(['user_id' => $user->id, 'product_id' => $product->id]);

        $response = $this->actingAs($user)->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity'   => 1,
        ]);

        $response->assertRedirect(route('cart.index'));
        $this->assertTrue($user->hasInWishlist($product->id));
    }

    public function test_expired_product_is_displayed_in_wishlist_with_disabled_purchase(): void
    {
        $user = User::create(['name' => 'User A', 'email' => 'usera4@test.com', 'password' => bcrypt('password'), 'role' => 'user']);
        $expiredProduct = $this->createProduct([
            'name'       => 'Susu Kedaluwarsa Test',
            'expired_at' => now()->subDays(10)->format('Y-m-d'),
        ]);

        Wishlist::create(['user_id' => $user->id, 'product_id' => $expiredProduct->id]);

        $response = $this->actingAs($user)->get(route('wishlist.index'));
        $response->assertStatus(200);
        $response->assertSee('Susu Kedaluwarsa Test');
        $response->assertSee('KEDALUWARSA');
        $response->assertSee('Tidak Dapat Dibeli');
    }
}
