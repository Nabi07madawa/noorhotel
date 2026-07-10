@extends('layouts.app')

@section('title', ($room->name ?? 'Chambre') . ' - NoorHotel')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

        {{-- Galerie --}}
        <div>
            <img src="{{ $room->image_url ?? 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80' }}"
                alt="{{ $room->name }}"
                class="w-full h-96 object-cover rounded-2xl shadow-lg">
            <div class="grid grid-cols-3 gap-2 mt-2">
                @foreach(['https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=300&q=80',
                          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=300&q=80',
                          'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=300&q=80'] as $img)
                <img src="{{ $img }}" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-80 transition">
                @endforeach
            </div>
        </div>

        {{-- Infos chambre --}}
        <div>
            <span class="bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1 rounded-full uppercase">{{ $room->type ?? 'Standard' }}</span>
            <h1 class="text-3xl font-bold text-gray-800 mt-3">{{ $room->name }}</h1>
            <div class="flex items-center gap-1 mt-2">
                @for($i = 0; $i < 5; $i++) <i class="fas fa-star text-amber-400 text-sm"></i> @endfor
                <span class="text-sm text-gray-400 ml-2">(48 avis)</span>
            </div>
            <p class="text-gray-600 mt-4 leading-relaxed">{{ $room->description ?? 'Une chambre élégante avec tout le confort moderne.' }}</p>

            {{-- Équipements --}}
            <div class="grid grid-cols-2 gap-2 mt-5">
                @foreach([
                    ['fas fa-user', ($room->capacity ?? 2) . ' personnes'],
                    ['fas fa-ruler-combined', ($room->surface ?? 25) . ' m²'],
                    ['fas fa-wifi', 'Wi-Fi gratuit'],
                    ['fas fa-snowflake', 'Climatisation'],
                    ['fas fa-tv', 'TV écran plat'],
                    ['fas fa-bath', 'Salle de bain privée'],
                ] as [$icon, $label])
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <i class="{{ $icon }} text-amber-600 w-5"></i> {{ $label }}
                </div>
                @endforeach
            </div>

            {{-- Prix et réservation --}}
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 mt-6">
                <div class="flex items-baseline gap-2 mb-4">
                    <span class="text-4xl font-bold text-amber-600">{{ number_format(($room->price_per_night ?? 0) * 655.957, 0, ',', ' ') }} FCFA</span>
                    <div class="text-sm text-gray-400 mt-1">≈ {{ number_format($room->price_per_night ?? 0, 0, ',', ' ') }} €</div>
                    <span class="text-gray-400">/nuit</span>
                </div>

                @auth
                <form action="{{ route('reservations.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Arrivée</label>
                            <input type="date" name="check_in" required min="{{ date('Y-m-d') }}" value="{{ request('check_in') }}"
                                class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Départ</label>
                            <input type="date" name="check_out" required value="{{ request('check_out') }}"
                                class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nombre de personnes</label>
                        <select name="guests" class="w-full border rounded-lg px-3 py-2 text-sm">
                            @for($i = 1; $i <= ($room->capacity ?? 2); $i++)
                            <option value="{{ $i }}">{{ $i }} personne{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit"
                        class="w-full bg-amber-600 text-white py-3 rounded-xl font-bold text-lg hover:bg-amber-700 transition">
                        <i class="fas fa-calendar-check mr-2"></i>Réserver maintenant
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}"
                    class="block w-full text-center bg-amber-600 text-white py-3 rounded-xl font-bold text-lg hover:bg-amber-700 transition">
                    <i class="fas fa-sign-in-alt mr-2"></i>Se connecter pour réserver
                </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
