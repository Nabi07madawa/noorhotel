@extends('layouts.app')

@section('title', isset($room) ? 'Modifier la chambre' : 'Ajouter une chambre')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">
        <i class="fas fa-bed text-amber-600 mr-2"></i>
        {{ isset($room) ? 'Modifier la chambre' : 'Ajouter une chambre' }}
    </h1>

    <div class="bg-white rounded-2xl shadow p-8">
        <form method="POST" action="{{ isset($room) ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($room)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nom de la chambre</label>
                    <input type="text" name="name" value="{{ old('name', $room->name ?? '') }}" required
                        class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="Ex: Chambre Deluxe Vue Mer">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Type</label>
                    <select name="type" class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500">
                        @foreach(['standard', 'deluxe', 'suite'] as $type)
                        <option value="{{ $type }}" {{ old('type', $room->type ?? '') == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Capacité (personnes)</label>
                    <input type="number" name="capacity" value="{{ old('capacity', $room->capacity ?? 2) }}" min="1" max="10" required
                        class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Prix par nuit (€)</label>
                    <input type="number" name="price_per_night" value="{{ old('price_per_night', $room->price_per_night ?? '') }}" step="0.01" required
                        class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="Ex: 150.00">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Surface (m²)</label>
                    <input type="number" name="surface" value="{{ old('surface', $room->surface ?? '') }}"
                        class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="Ex: 30">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="4" required
                        class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="Décrivez la chambre...">{{ old('description', $room->description ?? '') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">URL de l'image</label>
                    <input type="url" name="image_url" value="{{ old('image_url', $room->image_url ?? '') }}"
                        class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500"
                        placeholder="https://...">
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_available" id="is_available" value="1"
                        {{ old('is_available', $room->is_available ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 text-amber-600 rounded">
                    <label for="is_available" class="text-sm font-semibold text-gray-700">Chambre disponible</label>
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="has_wifi" id="has_wifi" value="1"
                        {{ old('has_wifi', $room->has_wifi ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 text-amber-600 rounded">
                    <label for="has_wifi" class="text-sm font-semibold text-gray-700">Wi-Fi inclus</label>
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <button type="submit"
                    class="bg-amber-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-amber-700 transition">
                    {{ isset($room) ? 'Mettre à jour' : 'Ajouter la chambre' }}
                </button>
                <a href="{{ route('admin.rooms.index') }}"
                    class="border border-gray-300 text-gray-600 px-8 py-3 rounded-xl hover:bg-gray-50 transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
