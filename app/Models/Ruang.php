<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ruang extends Model
{
    protected $fillable = [
        'nama_ruangan',
        'kapasitas',
        'fasilitas',
        'gedung_id',
        'status'
    ];

    public function gedung(): BelongsTo
    {
        return $this->belongsTo(Gedung::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
