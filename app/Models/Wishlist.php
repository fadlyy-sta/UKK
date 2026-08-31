<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Wishlist merepresentasikan tabel 'wishlists' di database.
 * Menyimpan data produk-produk favorit pengguna.
 */
class Wishlist extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'user_id',
        'product_id',
    ];

    /**
     * Relasi BelongsTo ke model User.
     * Item wishlist ini dimiliki oleh satu pengguna.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi BelongsTo ke model Product.
     * Item wishlist ini merujuk pada satu produk yang disukai.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
