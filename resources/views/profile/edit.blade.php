@extends('layouts.app')

@section('title', 'Mon Profil - NoorHotel')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">

    <h1 class="text-3xl font-bold text-gray-800 mb-2">Mon Profil</h1>
    <p class="text-gray-500 mb-8">Gérez vos informations personnelles et votre mot de passe</p>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Colonne gauche : avatar + infos rapides --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow p-6 text-center sticky top-24">
                <div class="w-24 h-24 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-4 text-4xl font-bold text-amber-600">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-sm text-gray-400 mt-1">{{ $user->email }}</p>
                <span class="mt-3 inline-block px-3 py-1 rounded-full text-xs font-bold
                    {{ $user->is_admin ? 'bg-purple-100 text-purple-700' : 'bg-amber-100 text-amber-700' }}">
                    {{ $user->is_admin ? 'Administrateur' : 'Client' }}
                </span>

                <div class="mt-5 border-t pt-5 space-y-2 text-sm text-left">
                    @if($user->phone)
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-phone text-amber-500 w-4"></i> {{ $user->phone }}
                    </div>
                    @endif
                    @if($user->city || $user->country)
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-map-marker-alt text-amber-500 w-4"></i>
                        {{ implode(', ', array_filter([$user->city, $user->country])) }}
                    </div>
                    @endif
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-calendar text-amber-500 w-4"></i>
                        Membre depuis {{ $user->created_at->format('M Y') }}
                    </div>
                </div>

                <div class="mt-5 border-t pt-5">
                    <a href="{{ route('reservations.index') }}"
                        class="block w-full text-center bg-amber-50 text-amber-700 border border-amber-200 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-amber-100 transition">
                        <i class="fas fa-calendar-check mr-2"></i>Mes réservations
                    </a>
                </div>
            </div>
        </div>

        {{-- Colonne droite : formulaires --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Informations personnelles --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-5 flex items-center gap-2">
                    <i class="fas fa-user text-amber-600"></i> Informations personnelles
                </h3>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nom complet</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500 @error('name') border-red-400 @enderror">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Adresse email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500 @error('email') border-red-400 @enderror">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Téléphone</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 bg-gray-100 border border-r-0 border-gray-300 rounded-l-xl text-sm text-gray-600 font-semibold">+225</span>
                                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                                    placeholder="07 00 00 00 00"
                                    class="flex-1 border border-gray-300 rounded-r-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Ville</label>
                            <input type="text" name="city" value="{{ old('city', $user->city) }}"
                                placeholder="Abidjan"
                                class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Adresse</label>
                            <input type="text" name="address" value="{{ old('address', $user->address) }}"
                                placeholder="Rue, quartier..."
                                class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pays</label>
                            <select name="country" class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500">
                                <option value="">-- Choisir --</option>
                                @foreach([
                                    "Côte d'Ivoire", "Sénégal", "Mali", "Burkina Faso", "Guinée",
                                    "Togo", "Bénin", "Niger", "Cameroun", "Congo", "France", "Autre"
                                ] as $pays)
                                <option value="{{ $pays }}" {{ old('country', $user->country) == $pays ? 'selected' : '' }}>
                                    {{ $pays }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end">
                        <button type="submit"
                            class="bg-amber-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-amber-700 transition">
                            <i class="fas fa-save mr-2"></i>Enregistrer
                        </button>
                    </div>
                </form>
            </div>

            {{-- Changer le mot de passe --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-5 flex items-center gap-2">
                    <i class="fas fa-lock text-amber-600"></i> Changer le mot de passe
                </h3>

                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe actuel</label>
                            <div class="relative">
                                <input type="password" name="current_password" id="cur_pass" required
                                    class="w-full border rounded-xl px-4 py-3 pr-12 focus:ring-amber-500 focus:border-amber-500 @error('current_password') border-red-400 @enderror"
                                    placeholder="••••••••">
                                <button type="button" onclick="togglePwd('cur_pass','eye1')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-amber-600">
                                    <i id="eye1" class="fas fa-eye-slash text-lg"></i>
                                </button>
                            </div>
                            @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nouveau mot de passe</label>
                            <div class="relative">
                                <input type="password" name="password" id="new_pass" required
                                    class="w-full border rounded-xl px-4 py-3 pr-12 focus:ring-amber-500 focus:border-amber-500 @error('password') border-red-400 @enderror"
                                    placeholder="Minimum 6 caractères">
                                <button type="button" onclick="togglePwd('new_pass','eye2')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-amber-600">
                                    <i id="eye2" class="fas fa-eye-slash text-lg"></i>
                                </button>
                            </div>
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Confirmer le nouveau mot de passe</label>
                            <div class="relative">
                                <input type="password" name="password_confirmation" id="conf_pass" required
                                    class="w-full border rounded-xl px-4 py-3 pr-12 focus:ring-amber-500 focus:border-amber-500"
                                    placeholder="••••••••">
                                <button type="button" onclick="togglePwd('conf_pass','eye3')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-amber-600">
                                    <i id="eye3" class="fas fa-eye-slash text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end">
                        <button type="submit"
                            class="bg-gray-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-gray-900 transition">
                            <i class="fas fa-key mr-2"></i>Modifier le mot de passe
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePwd(fieldId, iconId) {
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
