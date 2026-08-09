<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function getOrCreateCart()
    {
        if (Auth::check()) {
            $cart = Cart::firstOrCreate(
                ['user_id' => Auth::id()],
                ['total_price' => 0]
            );
        } else {
            $sessionId = session()->getId();
            $cart = Cart::firstOrCreate(
                ['session_id' => $sessionId],
                ['total_price' => 0]
            );
        }

        return $cart;
    }

    private function recalculateCartTotal(Cart $cart)
    {
        $total = $cart->cartItems->sum('total_price');
        $cart->update(['total_price' => $total]);
    }

    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cart->load(['cartItems.product.primaryImage', 'cartItems.product.category']);
        
        return view('cart.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok produk tidak mencukupi. Stok tersisa: ' . $product->stock);
        }

        $cart = $this->getOrCreateCart();
        $unitPrice = $product->effective_price;

        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existingItem) {
            $newQty = $existingItem->quantity + $request->quantity;
            if ($newQty > $product->stock) {
                return back()->with('error', 'Jumlah total melebihi stok yang tersedia (' . $product->stock . ').');
            }
            $existingItem->update([
                'quantity'    => $newQty,
                'unit_price'  => $unitPrice,
                'total_price' => $newQty * $unitPrice,
            ]);
        } else {
            CartItem::create([
                'cart_id'     => $cart->id,
                'product_id'  => $product->id,
                'quantity'    => $request->quantity,
                'unit_price'  => $unitPrice,
                'total_price' => $request->quantity * $unitPrice,
            ]);
        }

        $this->recalculateCartTotal($cart);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang!',
                'cart_count' => $cart->cartItems()->sum('quantity')
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk "' . $product->name . '" berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem = CartItem::with('product')->findOrFail($id);

        if ($request->quantity > $cartItem->product->stock) {
            return back()->with('error', 'Stok produk hanya tersisa ' . $cartItem->product->stock);
        }

        $unitPrice = $cartItem->product->effective_price;
        $cartItem->update([
            'quantity'    => $request->quantity,
            'unit_price'  => $unitPrice,
            'total_price' => $request->quantity * $unitPrice,
        ]);

        $this->recalculateCartTotal($cartItem->cart);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cart = $cartItem->cart;
        $cartItem->delete();

        $this->recalculateCartTotal($cart);

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
