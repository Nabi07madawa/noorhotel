@extends('layouts.app')

@section('title', 'Demande de modification / annulation')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">

    <div class="mb-6">
        <a href="{{ route('reservations.index') }}" class="text-sm text-gray-500 hover:text-amber-600 transition">
            <i class="fas fa-arrow-left mr-1"></i>Mes réservations
        </a>
    </div>

    <h1 class="text-3xl font-bold text-gray-800 mb-2">Demande client</h1>
    <p class="text-gray-500 mb-8">Modification ou annulation de réservation</p>

    {{-- Résumé de la réservation --}}
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 mb-8 flex gap-4">
        <img src="{{ $reservation->room->image_url ?? 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=200&q=80' }}"
            class="w-24 h-20 object-cover rounded-xl flex-shrink-0">
        <div>
            <div class="font-bold text-gray-800 text-lg">{{ $reservation->room->name }}</div>
            <div class="text-sm text-gray-500 mt-1">
                <i class="fas fa-calendar text-amber-500 mr-1"></i>
                Du {{ \Carbon\Carbon::parse($reservation->check_in)->format('d/m/Y') }}
                au {{ \Carbon\Carbon::parse($reservation->check_out)->format('d/m/Y') }}
            </div>
            <div class="text-sm text-gray-500 mt-1">
                <i class="fas fa-tag text-amber-500 mr-1"></i>
                {{ number_format($reservation->total_price * 655.957, 0, ',', ' ') }} FCFA
                <span class="text-gray-400">(≈ {{ number_format($reservation->total_price, 0, ',', ' ') }} €)</span>
            </div>
        </div>
    </div>

    {{-- Demande en attente --}}
    @if($hasPending)
    <div class="bg-yellow-50 border border-yellow-300 rounded-2xl p-5 flex items-center gap-4">
        <i class="fas fa-clock text-yellow-500 text-3xl"></i>
        <div>
            <div class="font-bold text-yellow-700">Demande en cours de traitement</div>
            <div class="text-sm text-yellow-600 mt-1">Vous avez déjà une demande en attente pour cette réservation. L'admin vous répondra sous 24h.</div>
        </div>
    </div>
    @else

    {{-- Formulaire --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <form action="{{ route('reservations.request.store', $reservation) }}" method="POST">
            @csrf

            {{-- Type de demande --}}
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-3">Type de demande</label>
                <div class="grid grid-cols-2 gap-4">
                    <label id="label-modification"
                        class="flex items-center gap-3 border-2 border-blue-400 bg-blue-50 rounded-xl p-4 cursor-pointer transition">
                        <input type="radio" name="type" value="modification" checked
                            class="text-blue-600" onchange="toggleType()">
                        <div>
                            <div class="font-bold text-blue-700 text-sm"><i class="fas fa-edit mr-1"></i>Modification</div>
                            <div class="text-xs text-gray-500">Changer les dates</div>
                        </div>
                    </label>
                    <label id="label-annulation"
                        class="flex items-center gap-3 border-2 border-gray-200 bg-white rounded-xl p-4 cursor-pointer transition">
                        <input type="radio" name="type" value="annulation"
                            class="text-red-600" onchange="toggleType()">
                        <div>
                            <div class="font-bold text-red-600 text-sm"><i class="fas fa-times-circle mr-1"></i>Annulation</div>
                            <div class="text-xs text-gray-500">Annuler la réservation</div>
                        </div>
                    </label>
                </div>
                @error('type') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            {{-- Nouvelles dates (modification seulement) --}}
            <div id="dates-section" class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-3">Nouvelles dates souhaitées</label>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Nouvelle arrivée</label>
                        <input type="date" name="new_check_in" min="{{ date('Y-m-d') }}"
                            value="{{ old('new_check_in') }}"
                            class="w-full border rounded-xl px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                        @error('new_check_in') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Nouveau départ</label>
                        <input type="date" name="new_check_out"
                            value="{{ old('new_check_out') }}"
                            class="w-full border rounded-xl px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                        @error('new_check_out') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Motif --}}
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Motif de la demande</label>
                <textarea name="reason" rows="4" required maxlength="500"
                    placeholder="Expliquez la raison de votre demande..."
                    class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500 resize-none">{{ old('reason') }}</textarea>
                @error('reason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Info --}}
            <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-600 mb-6 flex gap-3">
                <i class="fas fa-info-circle text-amber-500 mt-0.5 flex-shrink-0"></i>
                <span>Votre demande sera traitée par l'administration sous <strong>24h</strong>. Vous serez notifié dès qu'une décision sera prise.</span>
            </div>

            <button type="submit"
                class="w-full bg-amber-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-amber-700 transition">
                <i class="fas fa-paper-plane mr-2"></i>Envoyer la demande
            </button>
        </form>
    </div>

    @endif
</div>
@endsection

@push('scripts')
<script>
    function toggleType() {
        const type = document.querySelector('input[name="type"]:checked').value;
        const datesSection = document.getElementById('dates-section');
        const labelMod = document.getElementById('label-modification');
        const labelAnn = document.getElementById('label-annulation');

        if (type === 'annulation') {
            datesSection.classList.add('hidden');
            labelAnn.classList.add('border-red-400','bg-red-50');
            labelAnn.classList.remove('border-gray-200','bg-white');
            labelMod.classList.remove('border-blue-400','bg-blue-50');
            labelMod.classList.add('border-gray-200','bg-white');
        } else {
            datesSection.classList.remove('hidden');
            labelMod.classList.add('border-blue-400','bg-blue-50');
            labelMod.classList.remove('border-gray-200','bg-white');
            labelAnn.classList.remove('border-red-400','bg-red-50');
            labelAnn.classList.add('border-gray-200','bg-white');
        }
    }
</script>
@endpush
