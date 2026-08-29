<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProfileAndStoreMapFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(): Product
    {
        $category = Category::firstOrCreate(['slug' => 'sembako'], ['name' => 'Sembako']);
        return Product::create([
            'category_id'      => $category->id,
            'name'             => 'Beras Pandan Wangi 5kg',
            'slug'             => 'beras-pandan-wangi-5kg-' . uniqid(),
            'price'            => 65000,
            'discount_percent' => 0,
            'discount_price'   => 0,
            'stock'            => 100,
            'weight_grams'     => 5000,
            'description'      => 'Beras pulen berkualitas',
            'is_featured'      => true,
            'is_promo'         => false,
            'status'           => 'active',
            'expired_at'       => null,
        ]);
    }

    public function test_user_can_upload_and_update_profile_picture(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name'     => 'Customer Test',
            'email'    => 'customertest@test.com',
            'password' => bcrypt('password'),
            'role'     => 'user',
        ]);

        $file = UploadedFile::fake()->create('avatar.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($user)->post(route('profile.update'), [
            'name'   => 'Customer Test Updated',
            'email'  => 'customertest@test.com',
            'phone'  => '081234567890',
            'avatar' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Profil Anda berhasil diperbarui!');

        $user->refresh();
        $this->assertEquals('Customer Test Updated', $user->name);
        $this->assertNotNull($user->avatar);
        $this->assertTrue(str_starts_with($user->avatar, 'storage/avatars/'));

        $storedPath = str_replace('storage/', '', $user->avatar);
        Storage::disk('public')->assertExists($storedPath);
    }

    public function test_profile_page_displays_no_shipping_address_inputs(): void
    {
        $user = User::create([
            'name'     => 'Customer Test',
            'email'    => 'customer2@test.com',
            'password' => bcrypt('password'),
            'role'     => 'user',
        ]);

        $response = $this->actingAs($user)->get(route('profile.index'));
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Akun');
        $response->assertDontSee('Formulir Alamat Baru');
        $response->assertDontSee('Jadikan Alamat Utama Pengiriman');
    }

    public function test_checkout_runs_successfully_without_requiring_shipping_address(): void
    {
        $user = User::create([
            'name'     => 'Customer Pickup',
            'email'    => 'pickupcustomer@test.com',
            'phone'    => '089876543210',
            'password' => bcrypt('password'),
            'role'     => 'user',
        ]);

        $product = $this->createProduct();
        $cart = Cart::create(['user_id' => $user->id]);
        CartItem::create([
            'cart_id'      => $cart->id,
            'product_id'   => $product->id,
            'quantity'     => 1,
            'unit_price'   => $product->price,
            'total_price'  => $product->price,
        ]);

        $response = $this->actingAs($user)->post(route('checkout.process'), [
            'recipient_name'  => 'Customer Pickup',
            'recipient_phone' => '089876543210',
            'payment_method'  => 'Midtrans Snap',
            'notes'           => 'Diambil jam 15.00',
        ]);

        $response->assertRedirect();

        $order = Order::where('user_id', $user->id)->first();
        $this->assertNotNull($order);
        $this->assertEquals(0, $order->shipping_cost);
        $this->assertEquals('pickup', $order->fulfillment_type);
        $this->assertEquals('Menunggu Pembayaran', $order->status);
    }

    public function test_pickup_info_and_store_location_map_page_renders_successfully(): void
    {
        $response = $this->get(route('pickupInfo'));
        $response->assertStatus(200);
        $response->assertSee('Toko Kartini');
        $response->assertSee('Buka di Google Maps');
        $response->assertSee('maps/embed');
    }

    public function test_order_detail_page_displays_store_location_map_when_siap_diambil(): void
    {
        $user = User::create([
            'name'     => 'Customer Test',
            'email'    => 'customerorder@test.com',
            'password' => bcrypt('password'),
            'role'     => 'user',
        ]);

        $order = Order::create([
            'user_id'          => $user->id,
            'invoice_number'   => 'INV/KK/20260825/99999',
            'recipient_name'   => 'Customer Test',
            'recipient_phone'  => '081234567890',
            'full_address'     => 'Toko Kartini, Genuk, Semarang',
            'payment_method'   => 'Midtrans Snap',
            'subtotal'         => 65000,
            'shipping_cost'    => 0,
            'grand_total'      => 65000,
            'status'           => 'Siap Diambil',
            'fulfillment_type' => 'pickup',
        ]);

        $response = $this->actingAs($user)->get(route('orders.show', $order->id));
        $response->assertStatus(200);
        $response->assertSee('PESANAN ANDA SIAP DIAMBIL DI TOKO KARTINI!');
        $response->assertSee('Lokasi Pengambilan Pesanan (Toko Kartini)');
        $response->assertSee('maps/embed');
    }
}
