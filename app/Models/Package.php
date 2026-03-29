<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'origin',
        'destination',
        'price',
        'seat',
        'departure_date',
        'description',
        'image',
        'is_active',
    ];

    protected $casts = [
        'departure_date' => 'datetime',
        'price'          => 'decimal:2',
        'is_active'      => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function seatTerisi(): int
    {
        return $this->bookings()
            ->whereIn('status', ['dibayar', 'dikonfirmasi', 'selesai'])
            ->sum('qty');
    }

    public function seatTersedia(): int
    {
        return $this->seat - $this->seatTerisi();
    }
}
