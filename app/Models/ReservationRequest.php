<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReservationRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id', 'user_id', 'type', 'status',
        'new_check_in', 'new_check_out', 'reason', 'admin_note',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
