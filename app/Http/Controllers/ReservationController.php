<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = auth()->user()->reservations()->with('room')->latest()->paginate(10);

        $predictions = [];
        foreach ($reservations as $reservation) {
            $predictions[$reservation->id] = $this->getPrediction($reservation);
        }

        return view('reservations.index', compact('reservations', 'predictions'));
    }

    private function getPrediction(Reservation $reservation): array
    {
        $roomTypeMap = ['standard' => 0, 'deluxe' => 1, 'suite' => 2];
        $checkIn     = Carbon::parse($reservation->check_in);

        try {
            $response = Http::timeout(3)->post('http://127.0.0.1:8001/predict/cancellation', [
                'guests'          => $reservation->guests,
                'total_price'     => (float) $reservation->total_price,
                'room_type'       => $roomTypeMap[$reservation->room->type] ?? 0,
                'duration_nights' => $checkIn->diffInDays($reservation->check_out),
                'month'           => $checkIn->month,
            ]);
            return $response->json() ?? [];
        } catch (\Exception $e) {
            return [];
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id'   => 'required|exists:rooms,id',
            'check_in'  => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests'    => 'required|integer|min:1',
        ]);

        $room = Room::findOrFail($request->room_id);
        $nights = Carbon::parse($request->check_in)->diffInDays($request->check_out);
        $total = $room->price_per_night * $nights;

        $reservation = Reservation::create([
            'user_id'     => auth()->id(),
            'room_id'     => $request->room_id,
            'check_in'    => $request->check_in,
            'check_out'   => $request->check_out,
            'guests'      => $request->guests,
            'total_price' => $total,
            'status'      => 'pending',
        ]);

        return redirect()->route('payment.show', $reservation);
    }

    public function cancel(Reservation $reservation)
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
        $reservation->update(['status' => 'cancelled']);
        return back()->with('success', 'Réservation annulée avec succès.');
    }
}
