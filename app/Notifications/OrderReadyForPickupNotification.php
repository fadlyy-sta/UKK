<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Order;

class OrderReadyForPickupNotification extends Notification
{
    use Queueable;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id'       => $this->order->id,
            'invoice_number' => $this->order->invoice_number,
            'title'          => 'Pesanan Siap Diambil! 🏪',
            'message'        => 'Pesanan #' . $this->order->invoice_number . ' Anda sudah selesai disiapkan dan siap untuk diambil di toko KlikKartini.',
            'url'            => route('orders.show', $this->order->id),
            'type'           => 'ready_for_pickup',
        ];
    }
}
