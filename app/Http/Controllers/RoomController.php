<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query();

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->check_in && $request->check_out) {
            $query->whereDoesntHave('reservations', function ($q) use ($request) {
                $q->whereNotIn('status', ['cancelled'])
                  ->where('check_in', '<', $request->check_out)
                  ->where('check_out', '>', $request->check_in);
            });
        }

        $rooms = $query->where('is_available', true)->paginate(9);

        return view('rooms.index', compact('rooms'));
    }

    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }
}
