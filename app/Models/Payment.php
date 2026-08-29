<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_method',
        'transaction_id',
        'payment_type',
        'payment_status',
        'proof_of_payment',
        'amount',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'amount'  => 'decimal:2',
    ];

    /**
     * Accessor alias for proof_path -> proof_of_payment
     */
    public function getProofPathAttribute()
    {
        return $this->proof_of_payment;
    }

    /**
     * Accessor alias for status -> payment_status
     */
    public function getStatusAttribute()
    {
        return $this->payment_status;
    }

    /**
     * Accessor alias for transfer_amount -> amount
     */
    public function getTransferAmountAttribute()
    {
        return $this->amount;
    }

    /**
     * Helper accessor to extract Bank Name from notes or fallback
     */
    public function getBankNameAttribute()
    {
        if (!empty($this->attributes['notes']) && str_contains($this->attributes['notes'], 'Bank:')) {
            preg_match('/Bank:\s*([^|]+)/i', $this->attributes['notes'], $matches);
            return trim($matches[1] ?? 'BCA');
        }
        return $this->attributes['payment_method'] ?? 'BCA';
    }

    /**
     * Helper accessor to extract Sender Name from notes or fallback
     */
    public function getSenderNameAttribute()
    {
        if (!empty($this->attributes['notes']) && str_contains($this->attributes['notes'], 'Pengirim:')) {
            preg_match('/Pengirim:\s*(.*)/i', $this->attributes['notes'], $matches);
            return trim($matches[1] ?? 'Pelanggan');
        }
        return 'Pelanggan';
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
