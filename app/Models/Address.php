<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Address merepresentasikan tabel 'addresses' di database.
 * Menyimpan informasi alamat pengiriman pengguna.
 */
class Address extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'user_id',
        'recipient_name',
        'phone',
        'address_label',
        'full_address',
        'province',
        'city',
        'district',
        'postal_code',
        'latitude',
        'longitude',
        'is_primary',
    ];

    /**
     * Mendefinisikan tipe data untuk status primary, latitude, dan longitude.
     */
    protected $casts = [
        'is_primary' => 'boolean',
        'latitude'   => 'float',
        'longitude'  => 'float',
    ];

    /**
     * Relasi BelongsTo ke model User.
     * Sebuah alamat dimiliki oleh satu pengguna.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi HasMany ke model Order.
     * Sebuah alamat dapat digunakan di banyak pesanan.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
