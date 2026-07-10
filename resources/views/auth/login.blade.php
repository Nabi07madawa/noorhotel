@extends('layouts.app')

@section('title', 'Connexion - NoorHotel')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-100 flex items-center justify-center py-12 px-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <i class="fas fa-hotel text-5xl text-amber-600"></i>
            <h1 class="text-2xl font-bold text-gray-800 mt-3">Connexion</h1>
            <p class="text-gray-500 text-sm mt-1">Bienvenue à l'NoorHotel</p>
        </div>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-5 text-sm">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Adresse email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500 @error('email') border-red-400 @enderror"
                    placeholder="votre@email.com">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                        class="w-full border rounded-xl px-4 py-3 pr-12 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="••••••••">
                    <button type="button" onclick="togglePassword('password', 'eye-login')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-amber-600 transition">
                        <i id="eye-login" class="fas fa-eye-slash text-lg"></i>
                    </button>
                </div>
            </div>
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="rounded text-amber-600"> Se souvenir de moi
                </label>
            </div>
            <button type="submit"
                class="w-full bg-amber-600 text-white py-3 rounded-xl font-bold hover:bg-amber-700 transition text-lg">
                Se connecter
            </button>
        </form>

        @push('scripts')
        <script>
            function togglePassword(fieldId, iconId) {
                const input = document.getElementById(fieldId);
                const icon  = document.getElementById(iconId);
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                } else {
                    input.type = 'password';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                }
            }
        </script>
        @endpush

        <p class="text-center text-sm text-gray-500 mt-6">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="text-amber-600 font-semibold hover:underline">S'inscrire</a>
        </p>
    </div>
</div>
@endsection
