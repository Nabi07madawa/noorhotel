<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NoorHotel - Réservation en ligne')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans">

    {{-- Navbar --}}
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ url('/') }}" class="flex items-center">
                    <img src="{{ asset('images/logo.svg') }}" alt="NoorHotel" class="h-12 w-auto">
                </a>
                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
                    <a href="{{ url('/') }}" class="hover:text-amber-600 transition">Accueil</a>
                    <a href="{{ route('rooms.index') }}" class="hover:text-amber-600 transition">Chambres</a>
                    <a href="{{ route('rooms.index') }}#about" class="hover:text-amber-600 transition">À propos</a>
                    <a href="{{ route('rooms.index') }}#contact" class="hover:text-amber-600 transition">Contact</a>
                </div>
                <div class="flex items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-amber-600">Connexion</a>
                        <a href="{{ route('register') }}" class="bg-amber-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-amber-700 transition">Inscription</a>
                    @else
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="text-sm text-amber-700 font-semibold hover:underline">
                                <i class="fas fa-cog"></i> Admin
                            </a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-amber-600 transition">
                            <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-700 font-bold text-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            {{ auth()->user()->name }}
                        </a>
                        <a href="{{ route('reservations.index') }}" class="text-sm text-gray-600 hover:text-amber-600">Mes réservations</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700">Déconnexion</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto mt-4 px-4">
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto mt-4 px-4">
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Contenu principal --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="mb-3">
                    <img src="{{ asset('images/logo.svg') }}" alt="NoorHotel" class="h-14 w-auto brightness-0 invert opacity-90">
                </div>
                <p class="text-sm">Profitez d'un séjour inoubliable dans notre établissement 5 étoiles au cœur de la ville.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Liens rapides</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ url('/') }}" class="hover:text-amber-400 transition">Accueil</a></li>
                    <li><a href="{{ route('rooms.index') }}" class="hover:text-amber-400 transition">Nos chambres</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-amber-400 transition">Mon compte</a></li>
                </ul>
            </div>
            <div id="contact">
                <h4 class="text-white font-semibold mb-3">Contact</h4>
                <ul class="space-y-2 text-sm">
                    <li><i class="fas fa-phone mr-2 text-amber-500"></i>+225 07 00 00 00 00</li>
                    <li><i class="fas fa-envelope mr-2 text-amber-500"></i>contact@noorhotel.ci</li>
                    <li><i class="fas fa-map-marker-alt mr-2 text-amber-500"></i>Plateau, Abidjan, Côte d'Ivoire</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-700 text-center py-4 text-xs text-gray-500">
            © {{ date('Y') }} NoorHotel. Tous droits réservés. — Conçu par <span class="text-amber-400 font-semibold">NABIMADAWA</span>
        </div>
    </footer>

    {{-- Chatbot widget --}}
    @include('chat.widget')

    @stack('scripts')
</body>
</html>
