@extends('layouts.app')

@section('title', 'Nos Chambres - NoorHotel')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">

    {{-- Titre --}}
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-gray-800">Nos Chambres</h1>
        <p class="text-gray-500 mt-2">Choisissez l'hébergement qui vous convient</p>
    </div>

    {{-- Filtres --}}
    <form method="GET" action="{{ route('rooms.index') }}" class="bg-white rounded-2xl shadow p-6 mb-10 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Arrivée</label>
            <input type="date" name="check_in" value="{{ request('check_in') }}" min="{{ date('Y-m-d') }}"
                class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Départ</label>
            <input type="date" name="check_out" value="{{ request('check_out') }}"
                class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
            <select name="type" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
                <option value="">Tous les types</option>
                <option value="standard" {{ request('type') == 'standard' ? 'selected' : '' }}>Standard</option>
                <option value="deluxe" {{ request('type') == 'deluxe' ? 'selected' : '' }}>Deluxe</option>
                <option value="suite" {{ request('type') == 'suite' ? 'selected' : '' }}>Suite</option>
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-amber-600 text-white py-2 rounded-lg hover:bg-amber-700 transition font-semibold">
                <i class="fas fa-search mr-2"></i>Rechercher
            </button>
        </div>
    </form>

    {{-- Liste des chambres --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($rooms as $room)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition group">
            <div class="relative overflow-hidden">
                <img src="{{ $room->image_url ?? 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&q=80' }}"
                    alt="{{ $room->name }}"
                    class="w-full h-56 object-cover group-hover:scale-105 transition duration-300">
                <span class="absolute top-3 left-3 bg-amber-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase">
                    {{ $room->type }}
                </span>
                @if($room->is_available)
                    <span class="absolute top-3 right-3 bg-green-500 text-white text-xs px-2 py-1 rounded-full">Disponible</span>
                @else
                    <span class="absolute top-3 right-3 bg-red-500 text-white text-xs px-2 py-1 rounded-full">Indisponible</span>
                @endif
            </div>
            <div class="p-5">
                <h3 class="text-xl font-bold text-gray-800">{{ $room->name }}</h3>
                <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $room->description }}</p>
                <div class="flex flex-wrap gap-2 mt-3">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                        <i class="fas fa-user mr-1"></i>{{ $room->capacity }} pers.
                    </span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                        <i class="fas fa-ruler-combined mr-1"></i>{{ $room->surface ?? '25' }} m²
                    </span>
                    @if($room->has_wifi)
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                        <i class="fas fa-wifi mr-1"></i>Wi-Fi
                    </span>
                    @endif
                </div>
                <div class="flex items-center justify-between mt-4 pt-4 border-t">
                    <div>
                        <div>
                            <span class="text-2xl font-bold text-amber-600">{{ number_format($room->price_per_night * 655.957, 0, ',', ' ') }} FCFA</span>
                            <span class="text-gray-400 text-xs">/nuit</span>
                            <div class="text-xs text-gray-400">≈ {{ number_format($room->price_per_night, 0, ',', ' ') }} €</div>
                        </div>
                    </div>
                    <a href="{{ route('rooms.show', $room) }}"
                        class="bg-amber-600 text-white px-5 py-2 rounded-lg hover:bg-amber-700 transition text-sm font-semibold">
                        Réserver
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-16 text-gray-400">
            <i class="fas fa-bed text-5xl mb-4"></i>
            <p class="text-lg">Aucune chambre disponible pour le moment.</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-10">
        {{ $rooms->links() }}
    </div>
</div>
@endsection
