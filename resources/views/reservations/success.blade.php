@extends('layouts.app')

@section('title', 'Paiement réussi - NoorHotel')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-20 text-center">
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fas fa-check-circle text-5xl text-green-500"></i>
    </div>
    <h1 class="text-4xl font-bold text-gray-800 mb-3">Réservation confirmée !</h1>
    <p class="text-gray-500 text-lg mb-8">Votre paiement a été accepté. Un email de confirmation vous a été envoyé.</p>

    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-left mb-8">
        <h2 class="font-bold text-gray-800 mb-4">Détails de votre séjour</h2>
        <div class="grid grid-cols-2 gap-y-3 text-sm">
            <span class="text-gray-500">Chambre</span>
            <span class="font-semibold">{{ $reservation->room->name }}</span>
            <span class="text-gray-500">Arrivée</span>
            <span class="font-semibold">{{ \Carbon\Carbon::parse($reservation->check_in)->format('d/m/Y') }}</span>
            <span class="text-gray-500">Départ</span>
            <span class="font-semibold">{{ \Carbon\Carbon::parse($reservation->check_out)->format('d/m/Y') }}</span>
            <span class="text-gray-500">Montant payé</span>
            <div>
                <span class="font-bold text-green-600">{{ number_format($reservation->total_price * 655.957, 0, ',', ' ') }} FCFA</span>
                <div class="text-xs text-gray-400">≈ {{ number_format($reservation->total_price, 2, ',', ' ') }} €</div>
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('reservations.index') }}"
            class="bg-amber-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-amber-700 transition">
            <i class="fas fa-calendar mr-2"></i>Mes réservations
        </a>
        <a href="{{ url('/') }}"
            class="border-2 border-amber-600 text-amber-600 px-8 py-3 rounded-xl font-bold hover:bg-amber-50 transition">
            <i class="fas fa-home mr-2"></i>Accueil
        </a>
    </div>
</div>
@endsection
