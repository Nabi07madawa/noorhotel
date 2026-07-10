<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\ReservationRequest;
use Illuminate\Http\Request;

class ReservationRequestController extends Controller
{
    public function create(Reservation $reservation)
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
        abort_if(in_array($reservation->status, ['cancelled']), 403);

        $hasPending = $reservation->pendingRequest()->exists();

        return view('reservations.request', compact('reservation', 'hasPending'));
    }

    public function store(Request $request, Reservation $reservation)
    {
        abort_if($reservation->user_id !== auth()->id(), 403);

        $request->validate([
            'type'          => 'required|in:modification,annulation',
            'reason'        => 'required|string|min:10|max:500',
            'new_check_in'  => 'nullable|required_if:type,modification|date|after_or_equal:today',
            'new_check_out' => 'nullable|required_if:type,modification|date|after:new_check_in',
        ]);

        ReservationRequest::create([
            'reservation_id' => $reservation->id,
            'user_id'        => auth()->id(),
            'type'           => $request->type,
            'status'         => 'pending',
            'reason'         => $request->reason,
            'new_check_in'   => $request->new_check_in,
            'new_check_out'  => $request->new_check_out,
        ]);

        $msg = $request->type === 'annulation'
            ? 'Demande d\'annulation envoyée. L\'admin vous répondra sous 24h.'
            : 'Demande de modification envoyée. L\'admin vous répondra sous 24h.';

        return redirect()->route('reservations.index')->with('success', $msg);
    }
}
