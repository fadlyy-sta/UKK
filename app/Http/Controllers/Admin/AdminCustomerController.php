<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola data pelanggan (customer).
 * Menampilkan daftar pelanggan dan detail setiap pelanggan.
 */
class AdminCustomerController extends Controller
{
    /**
     * Menampilkan daftar semua pelanggan.
     * Dilengkapi dengan fitur pencarian dan pengurutan (sorting).
     */
    public function index(Request $request)
    {
        // Mengambil data user dengan role 'user' (pelanggan)
        // Menghitung jumlah pesanan dan total belanjaan mereka yang tidak dibatalkan
        $query = User::where('role', 'user')
            ->withCount('orders')
            ->withSum(['orders' => function ($q) {
                $q->where('status', '!=', 'Dibatalkan');
            }], 'grand_total');

        // Jika ada input pencarian, filter berdasarkan nama, email, atau telepon
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Fitur pengurutan data berdasarkan pilihan admin
        $sort = $request->get('sort', 'latest');
        if ($sort === 'most_orders') {
            $query->orderByDesc('orders_count'); // Urutkan berdasarkan pesanan terbanyak
        } elseif ($sort === 'highest_spent') {
            $query->orderByDesc('orders_sum_grand_total'); // Urutkan berdasarkan total belanja tertinggi
        } else {
            $query->latest(); // Urutkan dari data terbaru
        }

        // Membagi data menjadi beberapa halaman, 10 data per halaman (pagination)
        $customers = $query->paginate(10)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Menampilkan detail dari satu pelanggan tertentu beserta riwayat pesanannya.
     */
    public function show(User $customer)
    {
        // Mengambil relasi data alamat dan riwayat pesanan (termasuk produk di dalamnya)
        $customer->load(['addresses', 'orders.orderItems.product']);
        
        // Menghitung total uang yang sudah dihabiskan oleh pelanggan ini
        $totalSpent = $customer->orders()->where('status', '!=', 'Dibatalkan')->sum('grand_total');
        
        return view('admin.customers.show', compact('customer', 'totalSpent'));
    }
}
