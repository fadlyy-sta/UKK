<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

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

    protected $casts = [
        'paid_at'     => 'datetime',
        'received_at' => 'datetime',
        'subtotal'    => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    /**
     * Alias accessor for shipping_address -> full_address
     */
    public function getShippingAddressAttribute()
    {
        return $this->full_address;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
