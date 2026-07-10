<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'rooms'        => Room::count(),
            'reservations' => Reservation::count(),
            'users'        => User::where('is_admin', false)->count(),
            'revenue'      => Reservation::where('status', 'paid')->sum('total_price'),
        ];

        $latestReservations = Reservation::with(['user', 'room'])->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'latestReservations'));
    }
}
