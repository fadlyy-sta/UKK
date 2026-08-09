<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user')
            ->withCount('orders')
            ->withSum(['orders' => function ($q) {
                $q->where('status', '!=', 'Dibatalkan');
            }], 'grand_total');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $sort = $request->get('sort', 'latest');
        if ($sort === 'most_orders') {
            $query->orderByDesc('orders_count');
        } elseif ($sort === 'highest_spent') {
            $query->orderByDesc('orders_sum_grand_total');
        } else {
            $query->latest();
        }

        $customers = $query->paginate(10)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        $customer->load(['addresses', 'orders.orderItems.product']);
        $totalSpent = $customer->orders()->where('status', '!=', 'Dibatalkan')->sum('grand_total');
        
        return view('admin.customers.show', compact('customer', 'totalSpent'));
    }
}
