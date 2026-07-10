<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'room_id', 'check_in', 'check_out',
        'guests', 'total_price', 'status', 'stripe_payment_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function requests()
    {
        return $this->hasMany(ReservationRequest::class);
    }

    public function pendingRequest()
    {
        return $this->hasOne(ReservationRequest::class)->where('status', 'pending')->latest();
    }
}
