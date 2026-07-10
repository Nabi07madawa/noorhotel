<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReservationRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminRequestController extends Controller
{
    public function index()
    {
        $requests = ReservationRequest::with(['reservation.room', 'user'])
            ->latest()
            ->paginate(15);

        $pendingCount = ReservationRequest::where('status', 'pending')->count();

        return view('admin.requests.index', compact('requests', 'pendingCount'));
    }

    public function approve(Request $request, ReservationRequest $reservationRequest)
    {
        $request->validate(['admin_note' => 'nullable|string|max:500']);

        $reservation = $reservationRequest->reservation;

        if ($reservationRequest->type === 'annulation') {
            $reservation->update(['status' => 'cancelled']);
        } else {
            $reservation->update([
                'check_in'  => $reservationRequest->new_check_in,
                'check_out' => $reservationRequest->new_check_out,
                'total_price' => $reservation->room->price_per_night
                    * Carbon::parse($reservationRequest->new_check_in)
                        ->diffInDays($reservationRequest->new_check_out),
            ]);
        }

        $reservationRequest->update([
            'status'     => 'approved',
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', 'Demande approuvée avec succès.');
    }

    public function reject(Request $request, ReservationRequest $reservationRequest)
    {
        $request->validate(['admin_note' => 'required|string|min:5|max:500']);

        $reservationRequest->update([
            'status'     => 'rejected',
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', 'Demande refusée.');
    }
}
