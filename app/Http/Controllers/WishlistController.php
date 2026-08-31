<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller ini mengatur fitur daftar keinginan (wishlist).
 * Pengguna dapat menyimpan produk yang mereka minati ke dalam daftar ini untuk dibeli nanti.
 */
class WishlistController extends Controller
{
    /**
     * Menampilkan daftar semua produk yang ada di dalam wishlist pengguna saat ini.
     */
    public function index()
    {
        $user = Auth::user();
        $wishlists = Wishlist::where('user_id', $user->id)
            ->with(['product.category', 'product.primaryImage', 'product.packagings'])
            ->latest()
            ->paginate(12);

        return view('wishlist.index', compact('wishlists'));
    }

    /**
     * Menambahkan produk ke wishlist atau menghapusnya jika sudah ada di wishlist (sistem toggle).
     * Memerlukan pengguna untuk login terlebih dahulu.
     */
    public function toggle(Request $request, $productId)
    {
        if (!Auth::check()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu untuk menambahkan produk ke favorit.',
                    'redirect' => route('login')
                ], 401);
            }
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk menambahkan produk ke favorit.');
        }

        $product = Product::findOrFail($productId);
        $user = Auth::user();

        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $added = false;
            $message = 'Produk "' . $product->name . '" dihapus dari favorit.';
        } else {
            Wishlist::create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
            ]);
            $added = true;
            $message = 'Produk "' . $product->name . '" berhasil ditambahkan ke favorit.';
        }

        $wishlistCount = $user->wishlists()->count();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'added'   => $added,
                'message' => $message,
                'count'   => $wishlistCount,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Menghapus satu produk dari daftar wishlist secara spesifik.
     */
    public function destroy($id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->findOrFail($id);
        $productName = $wishlist->product ? $wishlist->product->name : 'Produk';
        $wishlist->delete();

        return back()->with('success', 'Produk "' . $productName . '" dihapus dari favorit.');
    }
}
