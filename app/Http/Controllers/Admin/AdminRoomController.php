<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class AdminRoomController extends Controller
{
    public function index()
    {
        $rooms = Room::latest()->paginate(15);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'type'             => 'required|in:standard,deluxe,suite',
            'description'      => 'required|string',
            'price_per_night'  => 'required|numeric|min:0',
            'capacity'         => 'required|integer|min:1',
            'surface'          => 'nullable|integer',
            'image_url'        => 'nullable|url',
        ]);

        $data['is_available'] = $request->boolean('is_available');
        $data['has_wifi']     = $request->boolean('has_wifi');

        Room::create($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Chambre ajoutée avec succès.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.form', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'type'             => 'required|in:standard,deluxe,suite',
            'description'      => 'required|string',
            'price_per_night'  => 'required|numeric|min:0',
            'capacity'         => 'required|integer|min:1',
            'surface'          => 'nullable|integer',
            'image_url'        => 'nullable|url',
        ]);

        $data['is_available'] = $request->boolean('is_available');
        $data['has_wifi']     = $request->boolean('has_wifi');

        $room->update($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Chambre mise à jour.');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return back()->with('success', 'Chambre supprimée.');
    }
}
