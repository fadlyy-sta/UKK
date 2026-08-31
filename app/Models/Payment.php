<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Payment merepresentasikan tabel 'payments' di database.
 * Menyimpan data transaksi pembayaran, status, dan bukti transfer.
 */
class Payment extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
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

    /**
     * Mendefinisikan tipe data untuk kolom tertentu.
     */
    protected $casts = [
        'paid_at' => 'datetime',
        'amount'  => 'decimal:2',
    ];

    /**
     * Accessor alias untuk mendapatkan properti proof_of_payment.
     */
    public function getProofPathAttribute()
    {
        return $this->proof_of_payment;
    }

    /**
     * Accessor alias untuk mendapatkan properti payment_status.
     */
    public function getStatusAttribute()
    {
        return $this->payment_status;
    }

    /**
     * Accessor alias untuk mendapatkan properti amount (jumlah transfer).
     */
    public function getTransferAmountAttribute()
    {
        return $this->amount;
    }

    /**
     * Accessor bantuan untuk mengambil Nama Bank dari kolom catatan (notes).
     * Jika tidak ada, default ke BCA atau metode pembayaran.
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
     * Accessor bantuan untuk mengambil Nama Pengirim dari kolom catatan (notes).
     * Jika tidak ada, default ke 'Pelanggan'.
     */
    public function getSenderNameAttribute()
    {
        if (!empty($this->attributes['notes']) && str_contains($this->attributes['notes'], 'Pengirim:')) {
            preg_match('/Pengirim:\s*(.*)/i', $this->attributes['notes'], $matches);
            return trim($matches[1] ?? 'Pelanggan');
        }
        return 'Pelanggan';
    }

    /**
     * Relasi BelongsTo ke model Order.
     * Sebuah pembayaran terkait dengan satu pesanan tertentu.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
