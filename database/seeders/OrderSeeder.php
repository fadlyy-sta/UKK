<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use App\Models\Product;
use App\Models\Address;
use App\Helpers\Helper;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::where('email', 'user@klikkartini.com')->first();
        $user2 = User::where('email', 'siti@klikkartini.com')->first();
        
        $products = Product::all();
        if ($products->count() < 3) return;

        $statuses = ['Selesai', 'Selesai', 'Selesai', 'Dikirim', 'Diproses', 'Menunggu Pembayaran'];

        // Create 6 realistic historical orders over the past few days
        foreach (range(1, 6) as $index) {
            $user = ($index % 2 === 1) ? $user1 : $user2;
            $address = $user->addresses()->first();
            $status = $statuses[$index - 1];

            $selectedProducts = $products->random(rand(2, 4));
            $subtotal = 0;
            $itemsData = [];

            foreach ($selectedProducts as $p) {
                $qty = rand(1, 3);
                $unitPrice = $p->effective_price;
                $itemSubtotal = $unitPrice * $qty;
                $subtotal += $itemSubtotal;

                $itemsData[] = [
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'product_price' => $p->price,
                    'discount_price' => $p->discount_price,
                    'quantity' => $qty,
                    'subtotal' => $itemSubtotal,
                    'weight_grams' => $p->weight_grams * $qty,
                ];
            }

            $shippingCost = 15000;
            $grandTotal = $subtotal + $shippingCost;
            $createdAt = now()->subDays(6 - $index);

            $order = Order::create([
                'invoice_number' => 'INV/KK/' . $createdAt->format('Ymd') . '/' . sprintf('%04d', $index),
                'user_id' => $user->id,
                'address_id' => $address ? $address->id : null,
                'recipient_name' => $user->name,
                'recipient_phone' => $user->phone ?? '08123456789',
                'full_address' => $address ? $address->full_address : 'Jl. Kartini No 10, Bandung',
                'status' => $status,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount_total' => 0,
                'grand_total' => $grandTotal,
                'payment_method' => ($index % 2 === 0) ? 'Transfer BCA' : 'QRIS',
                'notes' => 'Tolong packing rapi ya kak.',
                'tracking_number' => ($status === 'Dikirim' || $status === 'Selesai') ? 'KK-RESI-' . rand(100000, 999999) : null,
                'paid_at' => ($status !== 'Menunggu Pembayaran' && $status !== 'Dibatalkan') ? $createdAt : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($itemsData as $item) {
                $item['order_id'] = $order->id;
                $item['created_at'] = $createdAt;
                $item['updated_at'] = $createdAt;
                OrderItem::create($item);
            }

            // Create payment
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $order->payment_method,
                'payment_status' => ($status !== 'Menunggu Pembayaran' && $status !== 'Dibatalkan') ? 'paid' : 'pending',
                'amount' => $grandTotal,
                'paid_at' => ($status !== 'Menunggu Pembayaran' && $status !== 'Dibatalkan') ? $createdAt : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }
    }
}
