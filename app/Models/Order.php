<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Order merepresentasikan tabel 'orders' di database.
 * Menyimpan data pesanan, status pengiriman, serta total biaya.
 */
class Order extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'invoice_number',
        'user_id',
        'address_id',
        'recipient_name',
        'recipient_phone',
        'full_address',
        'status',
        'subtotal',
        'shipping_cost',
        'discount_total',
        'grand_total',
        'payment_method',
        'notes',
        'snap_token',
        'tracking_number',
        'paid_at',
        'received_at',
    ];

    /**
     * Mendefinisikan tipe data untuk kolom tertentu.
     */
    protected $casts = [
        'paid_at'     => 'datetime',
        'received_at' => 'datetime',
        'subtotal'    => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    /**
     * Accessor alias untuk mendapatkan alamat pengiriman secara lengkap.
     * Mengembalikan nilai dari kolom full_address.
     */
    public function getShippingAddressAttribute()
    {
        return $this->full_address;
    }

    /**
     * Relasi BelongsTo ke model User.
     * Sebuah pesanan dibuat oleh satu pengguna (pelanggan).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi BelongsTo ke model Address.
     * Sebuah pesanan dikirim ke satu alamat tertentu.
     */
    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * Relasi HasMany ke model OrderItem.
     * Sebuah pesanan dapat berisi banyak item produk.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi HasOne ke model Payment.
     * Sebuah pesanan memiliki satu catatan pembayaran.
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
