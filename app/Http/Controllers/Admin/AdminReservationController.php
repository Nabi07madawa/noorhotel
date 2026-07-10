<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class AdminReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['user', 'room'])->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $reservations = $query->paginate(15);
        return view('admin.reservations.index', compact('reservations'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,paid,cancelled']);
        $reservation->update(['status' => $request->status]);
        return back()->with('success', 'Statut mis à jour.');
    }
}
