<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Address;
use App\Models\Product;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)
            ->with(['cartItems.product.primaryImage'])
            ->first();

        if (!$cart || $cart->cartItems->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $addresses = $user->addresses()->get();
        $primaryAddress = $user->primaryAddress ?? $addresses->first();

        // Calculate total weight and shipping options
        $totalWeightGrams = $cart->cartItems->sum(function ($item) {
            return $item->product->weight_grams * $item->quantity;
        });

        // Shipping rates calculation
        $shippingOptions = [
            'instant' => [
                'name' => 'Kurir Toko Instant (Sampai Hari Ini)',
                'cost' => 10000,
                'desc' => 'Pengiriman super cepat 1-3 jam'
            ],
            'reguler' => [
                'name' => 'Pengiriman Reguler',
                'cost' => 15000,
                'desc' => 'Estimasi 1-2 hari kerja'
            ],
            'express' => [
                'name' => 'Pengiriman Express / Next Day',
                'cost' => 25000,
                'desc' => 'Garansi 1 hari sampai'
            ],
        ];

        return view('checkout.index', compact('cart', 'addresses', 'primaryAddress', 'totalWeightGrams', 'shippingOptions'));
    }

    public function process(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'recipient_name'  => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'full_address'    => ['required', 'string'],
            'shipping_service'=> ['required', 'string'],
            'payment_method'  => ['required', 'string'],
            'notes'           => ['nullable', 'string'],
        ], [
            'recipient_name.required'  => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor HP penerima wajib diisi.',
            'full_address.required'    => 'Alamat pengiriman wajib diisi.',
            'shipping_service.required'=> 'Pilih layanan pengiriman.',
            'payment_method.required'  => 'Pilih metode pembayaran.',
        ]);

        $cart = Cart::where('user_id', $user->id)->with('cartItems.product')->first();
        if (!$cart || $cart->cartItems->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Verify stock for all items
        foreach ($cart->cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                return back()->with('error', 'Stok produk "' . $item->product->name . '" tidak mencukupi (tersisa: ' . $item->product->stock . ').');
            }
        }

        // Shipping Costs Map
        $shippingCosts = [
            'instant' => 10000,
            'reguler' => 15000,
            'express' => 25000,
        ];
        $shippingCost = $shippingCosts[$request->shipping_service] ?? 15000;

        $subtotal = $cart->cartItems->sum('total_price');
        $grandTotal = $subtotal + $shippingCost;

        DB::beginTransaction();
        try {
            // Save address if user created/edited
            $address = Address::create([
                'user_id'        => $user->id,
                'recipient_name' => $request->recipient_name,
                'phone'          => $request->recipient_phone,
                'address_label'  => 'Alamat Pengiriman',
                'full_address'   => $request->full_address,
                'is_primary'     => ($user->addresses()->count() === 0),
            ]);

            // Generate Invoice
            $invoiceNumber = Helper::generateInvoiceNumber();

            $order = Order::create([
                'invoice_number' => $invoiceNumber,
                'user_id'        => $user->id,
                'address_id'     => $address->id,
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'full_address'   => $request->full_address,
                'status'         => 'Menunggu Pembayaran',
                'subtotal'       => $subtotal,
                'shipping_cost'  => $shippingCost,
                'discount_total' => 0,
                'grand_total'    => $grandTotal,
                'payment_method' => $request->payment_method,
                'notes'          => $request->notes,
            ]);

            // Create Order Items & Deduct Stock automatically
            foreach ($cart->cartItems as $item) {
                OrderItem::create([
                    'order_id'       => $order->id,
                    'product_id'     => $item->product_id,
                    'product_name'   => $item->product->name,
                    'product_price'  => $item->product->price,
                    'discount_price' => $item->product->discount_price,
                    'quantity'       => $item->quantity,
                    'subtotal'       => $item->total_price,
                    'weight_grams'   => $item->product->weight_grams * $item->quantity,
                ]);

                // Deduct Product Stock
                $item->product->decrement('stock', $item->quantity);
            }

            // Initial Payment Entry
            Payment::create([
                'order_id'       => $order->id,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'amount'         => $grandTotal,
            ]);

            // Clear Cart
            $cart->cartItems()->delete();
            $cart->update(['total_price' => 0]);

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Pesanan Anda berhasil dibuat dengan Invoice ' . $invoiceNumber . '. Silakan lakukan pembayaran!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }
}
