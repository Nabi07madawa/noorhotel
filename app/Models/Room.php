<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'type', 'description', 'price_per_night',
        'capacity', 'surface', 'image_url', 'is_available', 'has_wifi',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'has_wifi'     => 'boolean',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
