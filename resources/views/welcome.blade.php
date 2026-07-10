@extends('layouts.app')

@section('title', 'NoorHotel - Bienvenue')

@section('content')

{{-- Hero Section --}}
<section class="relative bg-cover bg-center h-screen flex items-center justify-center"
    style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600&q=80');">
    <div class="absolute inset-0 bg-black/55"></div>
    <div class="relative text-center text-white px-4">
        <h1 class="text-5xl md:text-7xl font-bold mb-4 drop-shadow-lg">Bienvenue à NoorHotel</h1>
        <p class="text-xl md:text-2xl mb-8 text-gray-200">Luxe, confort et élégance au cœur de la ville</p>
        <a href="{{ route('rooms.index') }}"
            class="bg-amber-600 hover:bg-amber-700 text-white text-lg font-semibold px-8 py-4 rounded-full transition shadow-lg">
            <i class="fas fa-bed mr-2"></i>Voir nos chambres
        </a>
    </div>
</section>

{{-- Statistiques --}}
<section class="bg-amber-600 text-white py-10">
    <div class="max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-6 text-center px-4">
        <div>
            <div class="text-4xl font-bold">150+</div>
            <div class="text-sm mt-1 text-amber-100">Chambres</div>
        </div>
        <div>
            <div class="text-4xl font-bold">5★</div>
            <div class="text-sm mt-1 text-amber-100">Étoiles</div>
        </div>
        <div>
            <div class="text-4xl font-bold">10k+</div>
            <div class="text-sm mt-1 text-amber-100">Clients satisfaits</div>
        </div>
        <div>
            <div class="text-4xl font-bold">24/7</div>
            <div class="text-sm mt-1 text-amber-100">Service</div>
        </div>
    </div>
</section>

{{-- Nos chambres populaires --}}
<section class="max-w-7xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-800">Nos Chambres</h2>
        <p class="text-gray-500 mt-2">Découvrez nos hébergements d'exception</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($rooms ?? [] as $room)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
                <img src="{{ $room->image_url ?? 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&q=80' }}"
                    alt="{{ $room->name }}" class="w-full h-56 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-bold text-gray-800">{{ $room->name }}</h3>
                    <p class="text-gray-500 text-sm mt-1">{{ Str::limit($room->description, 80) }}</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-amber-600 font-bold text-lg">{{ number_format($room->price_per_night, 0, ',', ' ') }} €/nuit</span>
                        <a href="{{ route('rooms.show', $room) }}"
                            class="bg-amber-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-amber-700 transition">
                            Réserver
                        </a>
                    </div>
                </div>
            </div>
        @empty
            @foreach([
                ['Standard', 'Chambre confortable avec vue sur jardin', '89', 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&q=80'],
                ['Deluxe', 'Spacieuse avec balcon et vue panoramique', '149', 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=600&q=80'],
                ['Suite', 'Suite luxueuse avec salon privatif', '299', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600&q=80'],
            ] as [$name, $desc, $price, $img])
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
                <img src="{{ $img }}" alt="{{ $name }}" class="w-full h-56 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-bold text-gray-800">Chambre {{ $name }}</h3>
                    <p class="text-gray-500 text-sm mt-1">{{ $desc }}</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-amber-600 font-bold text-lg">{{ $price }} €/nuit</span>
                        <a href="{{ route('rooms.index') }}"
                            class="bg-amber-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-amber-700 transition">
                            Voir plus
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        @endforelse
    </div>
    <div class="text-center mt-10">
        <a href="{{ route('rooms.index') }}" class="border-2 border-amber-600 text-amber-600 px-8 py-3 rounded-full font-semibold hover:bg-amber-600 hover:text-white transition">
            Voir toutes les chambres
        </a>
    </div>
</section>

{{-- Services --}}
<section class="bg-gray-100 py-16" id="about">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800">Nos Services</h2>
            <p class="text-gray-500 mt-2">Tout pour rendre votre séjour parfait</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            @foreach([
                ['fas fa-wifi', 'Wi-Fi Gratuit', 'Connexion haut débit dans tout l\'hôtel'],
                ['fas fa-swimming-pool', 'Piscine', 'Piscine chauffée ouverte toute l\'année'],
                ['fas fa-utensils', 'Restaurant', 'Cuisine gastronomique 7j/7'],
                ['fas fa-spa', 'Spa & Bien-être', 'Massages et soins exclusifs'],
                ['fas fa-parking', 'Parking', 'Parking sécurisé gratuit'],
                ['fas fa-concierge-bell', 'Conciergerie', 'Service personnalisé 24h/24'],
                ['fas fa-dumbbell', 'Salle de sport', 'Équipements modernes'],
                ['fas fa-shuttle-van', 'Navette', 'Transfert aéroport'],
            ] as [$icon, $title, $desc])
            <div class="bg-white rounded-xl p-6 shadow hover:shadow-md transition">
                <i class="{{ $icon }} text-3xl text-amber-600 mb-3"></i>
                <h4 class="font-semibold text-gray-800">{{ $title }}</h4>
                <p class="text-xs text-gray-500 mt-1">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Témoignages --}}
<section class="max-w-6xl mx-auto px-4 py-16">
    <div class="text-center mb-10">
        <h2 class="text-4xl font-bold text-gray-800">Avis Clients</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach([
            ['Sophie M.', 'Paris', 'Un séjour absolument magnifique ! Le personnel est aux petits soins et les chambres sont somptueuses.', 5],
            ['Jean-Pierre D.', 'Lyon', 'La suite royale était à couper le souffle. Nous reviendrons certainement !', 5],
            ['Marie L.', 'Bordeaux', 'Excellent rapport qualité-prix. Le spa est un must. Je recommande vivement.', 4],
        ] as [$name, $city, $review, $stars])
        <div class="bg-white rounded-2xl shadow p-6">
            <div class="flex text-amber-400 mb-3">
                @for($i = 0; $i < $stars; $i++) <i class="fas fa-star"></i> @endfor
            </div>
            <p class="text-gray-600 text-sm italic">"{{ $review }}"</p>
            <div class="mt-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-700 font-bold">
                    {{ substr($name, 0, 1) }}
                </div>
                <div>
                    <div class="font-semibold text-gray-800 text-sm">{{ $name }}</div>
                    <div class="text-xs text-gray-400">{{ $city }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

@endsection
