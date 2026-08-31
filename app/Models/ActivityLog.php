<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model ActivityLog merepresentasikan tabel 'activity_logs' di database.
 * Digunakan untuk merekam aktivitas atau riwayat tindakan pengguna dalam sistem.
 */
class ActivityLog extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'user_id',
        'action',
        'description',
        'ip_address',
    ];

    /**
     * Relasi BelongsTo ke model User.
     * Log ini terkait dengan satu pengguna tertentu.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
