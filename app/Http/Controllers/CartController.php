<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductPackaging;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Throwable;

/**
 * Controller ini bertugas mengelola keranjang belanja pelanggan.
 * Menangani proses menambah produk, mengubah jumlah (quantity), menghapus produk dari keranjang, serta menggabungkan keranjang pengunjung (guest) ketika mereka melakukan login.
 */
class CartController extends Controller
{
    /**
     * Mengambil keranjang yang sedang aktif atau membuat yang baru jika belum ada.
     * Jika pengunjung (guest) login, keranjangnya akan digabungkan (merge) dengan keranjang akun mereka.
     * ensuring guest session items are seamlessly merged upon login.
     */
    private function getOrCreateCart()
    {
        $sessionId = session()->getId();

        if (Auth::check()) {
            $userId = Auth::id();

            // 1. Get or create primary cart for authenticated user
            $cart = Cart::firstOrCreate(
                ['user_id' => $userId],
                ['total_price' => 0]
            );

            // 2. Merge any guest cart (by session_id) into authenticated user's cart
            $guestCart = Cart::where('session_id', $sessionId)
                ->where('id', '!=', $cart->id)
                ->where(function ($q) use ($userId) {
                    $q->whereNull('user_id')->orWhere('user_id', '!=', $userId);
                })
                ->first();

            if ($guestCart) {
                foreach ($guestCart->cartItems as $guestItem) {
                    $existing = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', $guestItem->product_id)
                        ->where('product_packaging_id', $guestItem->product_packaging_id)
                        ->first();

                    if ($existing) {
                        $existing->update([
                            'quantity'    => $existing->quantity + $guestItem->quantity,
                            'total_price' => ($existing->quantity + $guestItem->quantity) * $existing->unit_price,
                        ]);
                        $guestItem->delete();
                    } else {
                        $guestItem->update(['cart_id' => $cart->id]);
                    }
                }
                $guestCart->delete();
                $this->recalculateCartTotal($cart);
            }

            // 3. Consolidate any duplicate user_id carts
            $duplicateCarts = Cart::where('user_id', $userId)->where('id', '!=', $cart->id)->get();
            foreach ($duplicateCarts as $dup) {
                foreach ($dup->cartItems as $dupItem) {
                    $existing = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', $dupItem->product_id)
                        ->where('product_packaging_id', $dupItem->product_packaging_id)
                        ->first();
                    if ($existing) {
                        $existing->update([
                            'quantity'    => $existing->quantity + $dupItem->quantity,
                            'total_price' => ($existing->quantity + $dupItem->quantity) * $existing->unit_price,
                        ]);
                        $dupItem->delete();
                    } else {
                        $dupItem->update(['cart_id' => $cart->id]);
                    }
                }
                $dup->delete();
            }
            $this->recalculateCartTotal($cart);

        } else {
            $cart = Cart::firstOrCreate(
                ['session_id' => $sessionId],
                ['total_price' => 0]
            );
        }

        return $cart;
    }

    private function recalculateCartTotal(Cart $cart)
    {
        $cart->load('cartItems');
        $total = $cart->cartItems->sum('total_price');
        $cart->update(['total_price' => $total]);
    }

    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cart->load(['cartItems.product.primaryImage', 'cartItems.product.category', 'cartItems.packaging']);

        return view('cart.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $isJsonRequest = $request->ajax() || $request->expectsJson() || $request->wantsJson() || $request->header('Accept') === 'application/json';

        try {
            $request->validate([
                'product_id'           => ['required', 'exists:products,id'],
                'quantity'             => ['required', 'integer', 'min:1'],
                'product_packaging_id' => ['nullable', 'exists:product_packagings,id'],
            ]);

            $product = Product::findOrFail($request->product_id);

            // Backend Expiry Guard: Prevent adding expired products
            if ($product->is_expired) {
                $msg = 'Produk "' . $product->name . '" sudah kedaluwarsa dan tidak tersedia untuk dibeli.';
                if ($isJsonRequest) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            // Determine packaging details
            $packaging = null;
            $unitPrice = $product->effective_price;
            $packagingName = null;
            $multiplierQty = 1;

            if ($request->filled('product_packaging_id')) {
                $packaging = ProductPackaging::where('product_id', $product->id)
                    ->where('id', $request->product_packaging_id)
                    ->first();

                if ($packaging) {
                    $unitPrice     = $packaging->price;
                    $packagingName = $packaging->name;
                    $multiplierQty = $packaging->multiplier_qty;
                }
            } elseif ($product->packagings && $product->packagings->count() > 0) {
                // Auto fallback to default packaging if packaging ID not specified
                $defaultPkg = $product->packagings->where('is_default', true)->first() ?? $product->packagings->first();
                if ($defaultPkg) {
                    $packaging     = $defaultPkg;
                    $unitPrice     = $defaultPkg->price;
                    $packagingName = $defaultPkg->name;
                    $multiplierQty = $defaultPkg->multiplier_qty;
                }
            }

            // Calculate total required Pcs from product stock
            $requiredPcs = $request->quantity * $multiplierQty;

            if ($product->stock < $requiredPcs) {
                $msg = 'Stok produk tidak mencukupi (Tersisa: ' . $product->stock . ' Pcs). Pilihan ' . ($packagingName ?? '1 Pcs') . ' membutuhkan ' . $requiredPcs . ' Pcs.';
                if ($isJsonRequest) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            $cart = $this->getOrCreateCart();

            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->where('product_packaging_id', $packaging ? $packaging->id : null)
                ->first();

            if ($existingItem) {
                $newQty = $existingItem->quantity + $request->quantity;
                $newTotalPcs = $newQty * $multiplierQty;

                if ($newTotalPcs > $product->stock) {
                    $msg = 'Jumlah total melebihi stok yang tersedia (' . $product->stock . ' Pcs).';
                    if ($isJsonRequest) {
                        return response()->json(['success' => false, 'message' => $msg], 422);
                    }
                    return back()->with('error', $msg);
                }

                $existingItem->update([
                    'quantity'    => $newQty,
                    'unit_price'  => $unitPrice,
                    'total_price' => $newQty * $unitPrice,
                ]);
            } else {
                CartItem::create([
                    'cart_id'              => $cart->id,
                    'product_id'           => $product->id,
                    'product_packaging_id' => $packaging ? $packaging->id : null,
                    'packaging_name'       => $packagingName,
                    'quantity'             => $request->quantity,
                    'unit_price'           => $unitPrice,
                    'total_price'          => $request->quantity * $unitPrice,
                ]);
            }

            $this->recalculateCartTotal($cart);

            $displayName = $product->name . ($packagingName ? ' (' . $packagingName . ')' : '');

            if ($isJsonRequest) {
                return response()->json([
                    'success'    => true,
                    'message'    => 'Produk "' . $displayName . '" berhasil ditambahkan ke keranjang!',
                    'cart_count' => $cart->cartItems()->sum('quantity')
                ]);
            }

            return redirect()->route('cart.index')->with('success', 'Produk "' . $displayName . '" berhasil ditambahkan ke keranjang!');

        } catch (Throwable $e) {
            if ($isJsonRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses keranjang: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Gagal memproses keranjang: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $isJsonRequest = $request->ajax() || $request->expectsJson() || $request->wantsJson() || $request->header('Accept') === 'application/json';

        try {
            $request->validate([
                'quantity' => ['required', 'integer', 'min:1'],
            ]);

            $cartItem = CartItem::with(['product', 'packaging'])->findOrFail($id);

            // Backend Expiry Guard
            if ($cartItem->product->is_expired) {
                $msg = 'Produk "' . $cartItem->product->name . '" sudah kedaluwarsa dan tidak dapat diperbarui.';
                if ($isJsonRequest) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            $multiplierQty = $cartItem->packaging ? $cartItem->packaging->multiplier_qty : 1;
            $requiredPcs = $request->quantity * $multiplierQty;

            if ($requiredPcs > $cartItem->product->stock) {
                $msg = 'Stok produk hanya tersisa ' . $cartItem->product->stock . ' Pcs.';
                if ($isJsonRequest) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            $unitPrice = $cartItem->packaging ? $cartItem->packaging->price : $cartItem->product->effective_price;
            $cartItem->update([
                'quantity'    => $request->quantity,
                'unit_price'  => $unitPrice,
                'total_price' => $request->quantity * $unitPrice,
            ]);

            $this->recalculateCartTotal($cartItem->cart);
            $cartItem->cart->load('cartItems');

            if ($isJsonRequest) {
                return response()->json([
                    'success'       => true,
                    'message'       => 'Jumlah produk berhasil diperbarui.',
                    'item_subtotal' => \App\Helpers\Helper::rp($cartItem->total_price),
                    'cart_subtotal' => \App\Helpers\Helper::rp($cartItem->cart->total_price),
                    'cart_count'    => $cartItem->cart->cartItems()->sum('quantity'),
                ]);
            }

            return back()->with('success', 'Jumlah produk berhasil diperbarui.');

        } catch (Throwable $e) {
            if ($isJsonRequest) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        $isJsonRequest = $request->ajax() || $request->expectsJson() || $request->wantsJson() || $request->header('Accept') === 'application/json';

        try {
            $cartItem = CartItem::findOrFail($id);
            $cart = $cartItem->cart;
            $cartItem->delete();

            $this->recalculateCartTotal($cart);
            $cart->load(['cartItems.product']);

            $validSubtotal = $cart->cartItems->filter(fn($item) => !$item->product->is_expired)->sum('total_price');

            if ($isJsonRequest) {
                return response()->json([
                    'success'        => true,
                    'message'        => 'Produk berhasil dihapus dari keranjang.',
                    'cart_count'     => $cart->cartItems()->sum('quantity'),
                    'subtotal_rp'    => \App\Helpers\Helper::rp($validSubtotal),
                    'grand_total_rp' => \App\Helpers\Helper::rp($validSubtotal),
                    'is_empty'       => $cart->cartItems->count() === 0,
                ]);
            }

            return back()->with('success', 'Produk berhasil dihapus dari keranjang.');

        } catch (Throwable $e) {
            if ($isJsonRequest) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }
}
