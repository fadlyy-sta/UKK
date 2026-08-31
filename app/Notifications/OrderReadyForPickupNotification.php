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

    /**
     * Menentukan cara notifikasi dikirimkan (saluran/channel).
     * Di sini kita menggunakan 'database', yang berarti notifikasi akan disimpan ke dalam tabel 'notifications'.
     * Saat pembeli membuka aplikasi, mereka akan melihat ikon lonceng yang menampilkan notifikasi ini.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Menyusun format data yang akan disimpan ke dalam database.
     * Data ini berisi judul, pesan, dan tautan (URL) yang mengarahkan pembeli langsung ke halaman detail pesanan
     * saat mereka mengklik notifikasi tersebut.
     */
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
