@extends('layouts.app')

@section('title', 'Paiement - NoorHotel')

@php
    $xof = number_format($reservation->total_price * 655.957, 0, ',', ' ');
    $eur = number_format($reservation->total_price, 2, ',', ' ');
@endphp

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">
        <i class="fas fa-lock text-amber-600 mr-2"></i>Paiement sécurisé
    </h1>

    {{-- Récapitulatif --}}
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 mb-8">
        <h2 class="font-bold text-gray-800 mb-4">Récapitulatif de la réservation</h2>
        <div class="grid grid-cols-2 gap-y-2 text-sm">
            <span class="text-gray-500">Chambre</span>
            <span class="font-semibold">{{ $reservation->room->name }}</span>
            <span class="text-gray-500">Arrivée</span>
            <span class="font-semibold">{{ \Carbon\Carbon::parse($reservation->check_in)->format('d/m/Y') }}</span>
            <span class="text-gray-500">Départ</span>
            <span class="font-semibold">{{ \Carbon\Carbon::parse($reservation->check_out)->format('d/m/Y') }}</span>
            <span class="text-gray-500">Durée</span>
            <span class="font-semibold">{{ \Carbon\Carbon::parse($reservation->check_in)->diffInDays($reservation->check_out) }} nuit(s)</span>
            <span class="text-gray-500">Voyageurs</span>
            <span class="font-semibold">{{ $reservation->guests }} personne(s)</span>
        </div>
        <div class="border-t mt-4 pt-4">
            <div class="flex justify-between items-center">
                <span class="font-bold text-gray-800">Total à payer</span>
                <div class="text-right">
                    <div class="text-2xl font-bold text-amber-600">{{ $xof }} FCFA</div>
                    <div class="text-sm text-gray-400">≈ {{ $eur }} €</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Choix du mode de paiement --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="font-bold text-gray-800 mb-5">Choisissez votre mode de paiement</h2>

        {{-- Onglets --}}
        <div class="grid grid-cols-3 gap-3 mb-6">

            {{-- Orange Money --}}
            <button onclick="showTab('orange')" id="tab-orange"
                class="tab-btn flex flex-col items-center gap-2 border-2 border-orange-400 bg-orange-50 rounded-xl p-4 hover:bg-orange-100 transition">
                <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background:#FF6600">
                    <span class="text-white font-black text-lg">O</span>
                </div>
                <span class="text-xs font-bold text-orange-700">Orange Money</span>
            </button>

            {{-- Wave --}}
            <button onclick="showTab('wave')" id="tab-wave"
                class="tab-btn flex flex-col items-center gap-2 border-2 border-gray-200 bg-white rounded-xl p-4 hover:bg-blue-50 hover:border-blue-400 transition">
                <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background:#1A9BDB">
                    <svg viewBox="0 0 40 40" width="28" height="28" fill="none">
                        <path d="M6 20 Q13 8 20 20 Q27 32 34 20" stroke="white" stroke-width="4" stroke-linecap="round" fill="none"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-blue-600">Wave</span>
            </button>

            {{-- Carte bancaire --}}
            <button onclick="showTab('card')" id="tab-card"
                class="tab-btn flex flex-col items-center gap-2 border-2 border-gray-200 bg-white rounded-xl p-4 hover:bg-amber-50 hover:border-amber-400 transition">
                <div class="w-12 h-12 rounded-full bg-amber-600 flex items-center justify-center">
                    <i class="fas fa-credit-card text-white text-xl"></i>
                </div>
                <span class="text-xs font-bold text-amber-700">Carte bancaire</span>
            </button>
        </div>

        {{-- ===== Orange Money ===== --}}
        <div id="form-orange">
            <form action="{{ route('payment.process', $reservation) }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" value="orange_money">

                <div class="flex items-center gap-3 bg-orange-50 border border-orange-200 rounded-xl px-4 py-3 mb-5">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0" style="background:#FF6600">
                        <span class="text-white font-black">O</span>
                    </div>
                    <div>
                        <div class="font-bold text-orange-700 text-sm">Orange Money</div>
                        <div class="text-xs text-gray-500">Paiement mobile sécurisé</div>
                    </div>
                    <div class="ml-auto text-right">
                        <div class="font-bold text-orange-600 text-sm">{{ $xof }} FCFA</div>
                        <div class="text-xs text-gray-400">{{ $eur }} €</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Numéro Orange Money</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 bg-gray-100 border border-r-0 border-gray-300 rounded-l-xl text-sm text-gray-600 font-semibold">+225</span>
                        <input type="tel" name="phone" placeholder="07 00 00 00 00" required
                            class="flex-1 border border-gray-300 rounded-r-xl px-4 py-3 focus:ring-orange-500 focus:border-orange-500">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nom du titulaire</label>
                    <input type="text" name="holder_name" placeholder="Jean Dupont" required
                        class="w-full border rounded-xl px-4 py-3 focus:ring-orange-500 focus:border-orange-500">
                </div>
                <div class="bg-orange-50 rounded-xl p-4 text-sm text-orange-700 mb-5">
                    <i class="fas fa-info-circle mr-2"></i>
                    Vous recevrez un code de confirmation par SMS au <strong>+225</strong> pour valider le paiement.
                </div>
                <button type="submit" class="w-full text-white py-4 rounded-xl font-bold text-lg transition" style="background:#FF6600">
                    <i class="fas fa-mobile-alt mr-2"></i>Payer {{ $xof }} FCFA
                </button>
            </form>
        </div>

        {{-- ===== Wave ===== --}}
        <div id="form-wave" class="hidden">
            <form action="{{ route('payment.process', $reservation) }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" value="wave">

                <div class="flex items-center gap-3 bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 mb-5">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0" style="background:#1A9BDB">
                        <svg viewBox="0 0 40 40" width="22" height="22" fill="none">
                            <path d="M6 20 Q13 8 20 20 Q27 32 34 20" stroke="white" stroke-width="4" stroke-linecap="round" fill="none"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-bold text-blue-700 text-sm">Wave</div>
                        <div class="text-xs text-gray-500">Paiement mobile Wave</div>
                    </div>
                    <div class="ml-auto text-right">
                        <div class="font-bold text-blue-600 text-sm">{{ $xof }} FCFA</div>
                        <div class="text-xs text-gray-400">{{ $eur }} €</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Numéro Wave</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 bg-gray-100 border border-r-0 border-gray-300 rounded-l-xl text-sm text-gray-600 font-semibold">+225</span>
                        <input type="tel" name="phone" placeholder="05 00 00 00 00" required
                            class="flex-1 border border-gray-300 rounded-r-xl px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nom du titulaire</label>
                    <input type="text" name="holder_name" placeholder="Jean Dupont" required
                        class="w-full border rounded-xl px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="bg-blue-50 rounded-xl p-4 text-sm text-blue-700 mb-5">
                    <i class="fas fa-info-circle mr-2"></i>
                    Un lien de paiement Wave vous sera envoyé par SMS au <strong>+225</strong> pour confirmer.
                </div>
                <button type="submit" class="w-full text-white py-4 rounded-xl font-bold text-lg transition" style="background:#1A9BDB">
                    <svg viewBox="0 0 40 40" width="20" height="20" fill="none" class="inline mr-2">
                        <path d="M6 20 Q13 8 20 20 Q27 32 34 20" stroke="white" stroke-width="4" stroke-linecap="round" fill="none"/>
                    </svg>Payer {{ $xof }} FCFA
                </button>
            </form>
        </div>

        {{-- ===== Carte bancaire ===== --}}
        <div id="form-card" class="hidden">
            <form action="{{ route('payment.process', $reservation) }}" method="POST" id="stripe-form">
                @csrf
                <input type="hidden" name="payment_method" value="card">
                <input type="hidden" name="payment_method_id" id="payment-method-id">

                <div class="flex items-center gap-3 mb-5">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/200px-Mastercard-logo.svg.png" class="h-8" alt="Mastercard">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/200px-Visa_Inc._logo.svg.png" class="h-6" alt="Visa">
                    <span class="text-xs text-gray-400 ml-auto"><i class="fas fa-shield-alt mr-1 text-green-500"></i>Sécurisé SSL</span>
                </div>

                {{-- Montant carte en € --}}
                <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 mb-5 flex justify-between items-center">
                    <span class="text-sm text-gray-600 font-semibold">Montant débité</span>
                    <div class="text-right">
                        <div class="font-bold text-amber-600">{{ $eur }} €</div>
                        <div class="text-xs text-gray-400">≈ {{ $xof }} FCFA</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nom sur la carte</label>
                    <input type="text" name="card_name" placeholder="Jean Dupont" required
                        class="w-full border rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Numéro de carte</label>
                    <div id="card-element" class="border rounded-xl px-4 py-3 bg-gray-50 focus-within:ring-2 focus-within:ring-amber-500"></div>
                    <div id="card-errors" class="text-red-500 text-sm mt-2"></div>
                </div>
                <button type="submit" id="submit-btn"
                    class="w-full bg-amber-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-amber-700 transition mt-2">
                    <i class="fas fa-lock mr-2"></i>Payer {{ $eur }} €
                </button>
            </form>
        </div>

        <p class="text-xs text-gray-400 text-center mt-5">
            <i class="fas fa-shield-alt mr-1 text-green-500"></i>
            Paiement 100% sécurisé — Vos données sont chiffrées
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
    const tabs = ['orange', 'wave', 'card'];

    function showTab(name) {
        tabs.forEach(t => {
            document.getElementById('form-' + t).classList.add('hidden');
            const btn = document.getElementById('tab-' + t);
            btn.classList.remove('border-orange-400','bg-orange-50','border-blue-400','bg-blue-50','border-amber-400','bg-amber-50');
            btn.classList.add('border-gray-200','bg-white');
        });
        document.getElementById('form-' + name).classList.remove('hidden');
        const active = document.getElementById('tab-' + name);
        active.classList.remove('border-gray-200','bg-white');
        if (name === 'orange') active.classList.add('border-orange-400','bg-orange-50');
        if (name === 'wave')   active.classList.add('border-blue-400','bg-blue-50');
        if (name === 'card')   active.classList.add('border-amber-400','bg-amber-50');
    }

    const stripe = Stripe('{{ config("services.stripe.key") }}');
    const elements = stripe.elements();
    const cardElement = elements.create('card', {
        style: { base: { fontSize: '16px', color: '#374151', '::placeholder': { color: '#9ca3af' } } }
    });
    cardElement.mount('#card-element');

    cardElement.on('change', ({error}) => {
        document.getElementById('card-errors').textContent = error ? error.message : '';
    });

    document.getElementById('stripe-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('submit-btn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Traitement...';

        const {paymentMethod, error} = await stripe.createPaymentMethod({
            type: 'card', card: cardElement,
            billing_details: { name: document.querySelector('[name=card_name]').value }
        });

        if (error) {
            document.getElementById('card-errors').textContent = error.message;
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-lock mr-2"></i>Payer';
        } else {
            document.getElementById('payment-method-id').value = paymentMethod.id;
            e.target.submit();
        }
    });
</script>
@endpush
