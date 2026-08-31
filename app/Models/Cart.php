<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Cart merepresentasikan tabel 'carts' di database.
 * Menyimpan data keranjang belanja pengguna sebelum proses checkout.
 */
class Cart extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'user_id',
        'session_id',
        'total_price',
    ];

    /**
     * Relasi BelongsTo ke model User.
     * Keranjang ini dimiliki oleh seorang pengguna (opsional jika menggunakan session_id).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi HasMany ke model CartItem.
     * Sebuah keranjang belanja memiliki banyak item/produk di dalamnya.
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
