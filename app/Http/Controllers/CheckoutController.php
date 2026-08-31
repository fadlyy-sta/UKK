<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Services\ShippingService;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Controller ini menangani proses checkout (penyelesaian pembelian).
 * Berfungsi untuk merangkum keranjang belanja, menghitung total, dan membuat data pesanan (Order).
 */
class CheckoutController extends Controller
{
    /**
     * Mengambil data keranjang belanja aktif pengguna untuk diproses saat checkout.
     */
    private function getCartForCheckout()
    {
        $sessionId = session()->getId();
        $userId = Auth::id();

        // 1. Try fetching user cart first
        $cart = Cart::where('user_id', $userId)
            ->with(['cartItems.product.primaryImage', 'cartItems.product.category', 'cartItems.packaging'])
            ->first();

        // 2. If no user cart or user cart has 0 items, check session cart
        if ((!$cart || $cart->cartItems->count() === 0) && $sessionId) {
            $sessionCart = Cart::where('session_id', $sessionId)
                ->with(['cartItems.product.primaryImage', 'cartItems.product.category', 'cartItems.packaging'])
                ->first();

            if ($sessionCart && $sessionCart->cartItems->count() > 0) {
                if ($userId) {
                    // Attach guest session items to user cart
                    if ($cart) {
                        foreach ($sessionCart->cartItems as $item) {
                            $existing = $cart->cartItems->where('product_id', $item->product_id)
                                ->where('product_packaging_id', $item->product_packaging_id)
                                ->first();

                            if ($existing) {
                                $existing->update([
                                    'quantity'    => $existing->quantity + $item->quantity,
                                    'total_price' => ($existing->quantity + $item->quantity) * $existing->unit_price,
                                ]);
                                $item->delete();
                            } else {
                                $item->update(['cart_id' => $cart->id]);
                            }
                        }
                        $sessionCart->delete();
                    } else {
                        $sessionCart->update(['user_id' => $userId]);
                        $cart = $sessionCart;
                    }
                } else {
                    $cart = $sessionCart;
                }
            }
        }

        return $cart;
    }

    public function index()
    {
        $cart = $this->getCartForCheckout();

        if (!$cart || $cart->cartItems->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        // Check for any expired items in the cart
        $expiredItems = $cart->cartItems->filter(function ($item) {
            return $item->product->is_expired;
        });

        if ($expiredItems->count() > 0) {
            session()->flash('warning', 'Beberapa produk di keranjang Anda telah kedaluwarsa dan tidak dapat dibeli. Silakan hapus produk kedaluwarsa sebelum melanjutkan checkout.');
        }

        $addresses = Address::where('user_id', Auth::id())->get();
        $primaryAddress = $addresses->where('is_primary', true)->first() ?? $addresses->first();

        $subtotal = $cart->cartItems->filter(fn($item) => !$item->product->is_expired)->sum(function ($item) {
            return $item->unit_price * $item->quantity;
        });

        // Click & Collect Shipping Info: Always Rp 0 Ongkir
        $shippingInfo = ShippingService::calculateShippingInfo($primaryAddress, $subtotal);

        return view('checkout.index', compact(
            'cart',
            'addresses',
            'primaryAddress',
            'subtotal',
            'shippingInfo',
            'expiredItems'
        ));
    }

    /**
     * Memproses pembuatan pesanan ke dalam database (Order Creation).
     * 
     * Alur:
     * 1. Validasi input pengguna (seperti nama & nomor HP penerima).
     * 2. Pengecekan ulang ketersediaan stok dan memastikan produk tidak kedaluwarsa.
     * 3. Menyimpan data pesanan (Order) dan daftar barangnya (OrderItem).
     * 4. Mengurangi stok produk di database secara otomatis.
     * 5. Mengosongkan keranjang belanja yang sudah berhasil di-checkout.
     */
    public function process(Request $request)
    {
        $request->validate([
            'recipient_name'   => ['required', 'string', 'max:255'],
            'recipient_phone'  => ['required', 'string', 'regex:/^[0-9]+$/', 'min:8', 'max:20'],
            'notes'            => ['nullable', 'string'],
        ], [
            'recipient_name.required'  => 'Nama pembeli / pemengambil pesanan wajib diisi.',
            'recipient_phone.required' => 'Nomor WhatsApp / Telepon wajib diisi.',
            'recipient_phone.regex'    => 'Nomor WhatsApp hanya boleh berisi angka.',
        ]);

        $cart = $this->getCartForCheckout();

        if (!$cart || $cart->cartItems->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        // Backend Expiry Guard: Prevent checkout if any item is expired
        foreach ($cart->cartItems as $item) {
            if ($item->product->is_expired) {
                return redirect()->route('cart.index')->with('error', 'Pesanan tidak dapat diproses karena produk "' . $item->product->name . '" telah melewati tanggal kedaluwarsa. Silakan hapus produk tersebut dari keranjang.');
            }
        }

        // Check stock availability (accounting for packaging multiplier)
        foreach ($cart->cartItems as $item) {
            $multiplier = $item->packaging ? $item->packaging->multiplier_qty : 1;
            $requiredPcs = $item->quantity * $multiplier;
            if ($item->product->stock < $requiredPcs) {
                return back()->with('error', 'Stok produk "' . $item->product->name . '" tidak mencukupi (Tersisa: ' . $item->product->stock . ' Pcs). Pilihan ' . ($item->packaging_name ?? '1 Pcs') . ' membutuhkan ' . $requiredPcs . ' Pcs.');
            }
        }

        $addresses = Address::where('user_id', Auth::id())->get();
        $selectedAddress = $addresses->where('is_primary', true)->first() ?? $addresses->first();
        $fullAddress = $request->input('full_address', $selectedAddress ? $selectedAddress->full_address : 'Pengambilan Langsung di Toko KlikKartini (Genuk, Semarang)');

        DB::beginTransaction();
        try {
            // Recalculate subtotal strictly from actual database packaging/product prices
            $subtotal = 0;
            $itemsToCreate = [];

            foreach ($cart->cartItems as $item) {
                $actualPrice  = $item->unit_price;
                $itemSubtotal = $actualPrice * $item->quantity;
                $subtotal    += $itemSubtotal;

                $itemsToCreate[] = [
                    'product_id'           => $item->product_id,
                    'product_packaging_id' => $item->product_packaging_id,
                    'packaging_name'       => $item->packaging_name,
                    'product_name'         => $item->product->name . ($item->packaging_name ? ' (' . $item->packaging_name . ')' : ''),
                    'product_price'        => $actualPrice,
                    'discount_price'       => $item->product->discount_price,
                    'quantity'             => $item->quantity,
                    'subtotal'             => $itemSubtotal,
                    'weight_grams'         => ($item->product->weight_grams ?? 100) * $item->quantity * ($item->packaging ? $item->packaging->multiplier_qty : 1),
                    'product'              => $item->product,
                    'packaging'            => $item->packaging,
                ];
            }

            // Click & Collect System: Fixed Rp 0 Ongkir
            $shippingCost = 0;
            $grandTotal   = $subtotal;

            $invoiceNumber = Helper::generateInvoiceNumber();

            $order = Order::create([
                'user_id'          => Auth::id(),
                'address_id'       => $selectedAddress ? $selectedAddress->id : null,
                'invoice_number'   => $invoiceNumber,
                'recipient_name'   => $request->recipient_name,
                'recipient_phone'  => $request->recipient_phone,
                'full_address'     => $fullAddress,
                'fulfillment_type' => 'pickup',
                'payment_method'   => 'Midtrans Snap',
                'subtotal'         => $subtotal,
                'shipping_cost'    => $shippingCost,
                'grand_total'      => $grandTotal,
                'status'           => 'Menunggu Pembayaran',
                'notes'            => ($request->notes ? $request->notes . ' | ' : '') . 'Metode: Ambil Langsung di Toko KlikKartini',
            ]);

            // Save Order Items & Deduct Stock in Pcs
            foreach ($itemsToCreate as $itemData) {
                $product = $itemData['product'];
                $packaging = $itemData['packaging'];
                unset($itemData['product'], $itemData['packaging']);

                $itemData['order_id'] = $order->id;
                OrderItem::create($itemData);

                // Auto Deduct Stock in Pcs
                $multiplier = $packaging ? $packaging->multiplier_qty : 1;
                $deductPcs = $itemData['quantity'] * $multiplier;
                $product->decrement('stock', $deductPcs);
            }

            // Clear Cart only after order is created successfully
            $cart->cartItems()->delete();
            $cart->update(['total_price' => 0]);

            DB::commit();

            return redirect()->route('orders.show', $order->id)->with('success', 'Pesanan Anda berhasil dibuat! Silakan selesaikan pembayaran melalui Midtrans.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }
}
