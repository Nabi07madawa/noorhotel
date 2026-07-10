@extends('layouts.app')

@section('title', 'Admin - Chambres')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-bed text-amber-600 mr-2"></i>Gestion des chambres
        </h1>
        <a href="{{ route('admin.rooms.create') }}"
            class="bg-amber-600 text-white px-5 py-2 rounded-xl font-semibold hover:bg-amber-700 transition">
            <i class="fas fa-plus mr-2"></i>Ajouter une chambre
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-gray-500">
                    <th class="px-6 py-4 font-semibold">Photo</th>
                    <th class="px-6 py-4 font-semibold">Nom</th>
                    <th class="px-6 py-4 font-semibold">Type</th>
                    <th class="px-6 py-4 font-semibold">Capacité</th>
                    <th class="px-6 py-4 font-semibold">Prix/nuit</th>
                    <th class="px-6 py-4 font-semibold">Statut</th>
                    <th class="px-6 py-4 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rooms as $room)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <img src="{{ $room->image_url ?? 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=100&q=80' }}"
                            class="w-16 h-12 object-cover rounded-lg">
                    </td>
                    <td class="px-6 py-4 font-semibold text-gray-800">{{ $room->name }}</td>
                    <td class="px-6 py-4 capitalize">{{ $room->type }}</td>
                    <td class="px-6 py-4">{{ $room->capacity }} pers.</td>
                    <td class="px-6 py-4 text-amber-600 font-bold">{{ number_format($room->price_per_night, 0, ',', ' ') }} €</td>
                    <td class="px-6 py-4">
                        @if($room->is_available)
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-semibold">Disponible</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-semibold">Indisponible</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.rooms.edit', $room) }}"
                                class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg text-xs hover:bg-blue-200 transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST"
                                onsubmit="return confirm('Supprimer cette chambre ?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-100 text-red-600 px-3 py-1 rounded-lg text-xs hover:bg-red-200 transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-400">Aucune chambre</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $rooms->links() }}</div>
</div>
@endsection
