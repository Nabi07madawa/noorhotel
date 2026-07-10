@extends('layouts.app')

@section('title', 'Inscription - NoorHotel')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-100 flex items-center justify-center py-12 px-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <i class="fas fa-hotel text-5xl text-amber-600"></i>
            <h1 class="text-2xl font-bold text-gray-800 mt-3">Créer un compte</h1>
            <p class="text-gray-500 text-sm mt-1">Rejoignez l'NoorHotel</p>
        </div>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-5 text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nom complet</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500 @error('name') border-red-400 @enderror"
                    placeholder="Jean Dupont">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Adresse email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500 @error('email') border-red-400 @enderror"
                    placeholder="votre@email.com">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                        class="w-full border rounded-xl px-4 py-3 pr-12 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="Minimum 8 caractères">
                    <button type="button" onclick="togglePassword('password', 'eye-pass')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-amber-600 transition">
                        <i id="eye-pass" class="fas fa-eye-slash text-lg"></i>
                    </button>
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Confirmer le mot de passe</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="w-full border rounded-xl px-4 py-3 pr-12 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="••••••••">
                    <button type="button" onclick="togglePassword('password_confirmation', 'eye-confirm')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-amber-600 transition">
                        <i id="eye-confirm" class="fas fa-eye-slash text-lg"></i>
                    </button>
                </div>
            </div>
            <button type="submit"
                class="w-full bg-amber-600 text-white py-3 rounded-xl font-bold hover:bg-amber-700 transition text-lg">
                Créer mon compte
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
            Déjà un compte ?
            <a href="{{ route('login') }}" class="text-amber-600 font-semibold hover:underline">Se connecter</a>
        </p>
    </div>
</div>
@endsection
