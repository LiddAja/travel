<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'qty',
        'total_price',
        'status',
        'bukti_pembayaran',
        'catatan',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending'      => 'Menunggu Pembayaran',
            'dibayar'      => 'Sudah Dibayar',
            'dikonfirmasi' => 'Dikonfirmasi',
            'selesai'      => 'Selesai',
            'dibatalkan'   => 'Dibatalkan',
            default        => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending'      => 'badge-warning',
            'dibayar'      => 'badge-info',
            'dikonfirmasi' => 'badge-primary',
            'selesai'      => 'badge-success',
            'dibatalkan'   => 'badge-danger',
            default        => 'badge-secondary',
        };
    }
}
