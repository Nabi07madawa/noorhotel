@extends('layouts.app')

@section('title', 'Mes Réservations - NoorHotel')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Mes Réservations</h1>

    @forelse($reservations as $reservation)
    <div class="bg-white rounded-2xl shadow mb-5 overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-4">
            <img src="{{ $reservation->room->image_url ?? 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=300&q=80' }}"
                class="w-full h-full object-cover min-h-32 md:max-h-40">
            <div class="p-5 md:col-span-2">
                <h3 class="text-xl font-bold text-gray-800">{{ $reservation->room->name ?? 'Chambre' }}</h3>
                <div class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-calendar mr-1 text-amber-500"></i>
                    Du {{ \Carbon\Carbon::parse($reservation->check_in)->format('d/m/Y') }}
                    au {{ \Carbon\Carbon::parse($reservation->check_out)->format('d/m/Y') }}
                </div>
                <div class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-moon mr-1 text-amber-500"></i>
                    {{ \Carbon\Carbon::parse($reservation->check_in)->diffInDays($reservation->check_out) }} nuit(s)
                </div>
                <div class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-user mr-1 text-amber-500"></i>
                    {{ $reservation->guests }} personne(s)
                </div>
            </div>
            <div class="p-5 border-l flex flex-col justify-between">
                <div>
                    <div class="text-2xl font-bold text-amber-600">{{ number_format($reservation->total_price * 655.957, 0, ',', ' ') }} FCFA</div>
                    <div class="text-xs text-gray-400">≈ {{ number_format($reservation->total_price, 0, ',', ' ') }} €</div>
                    <div class="mt-2">
                        @php
                            $status = $reservation->status ?? 'pending';
                            $colors = ['pending' => 'yellow', 'confirmed' => 'green', 'paid' => 'blue', 'cancelled' => 'red'];
                            $labels = ['pending' => 'En attente', 'confirmed' => 'Confirmée', 'paid' => 'Payée', 'cancelled' => 'Annulée'];
                            $color = $colors[$status] ?? 'gray';
                            $label = $labels[$status] ?? $status;
                        @endphp
                        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-{{ $color }}-100 text-{{ $color }}-700">
                            {{ $label }}
                        </span>
                    </div>
                </div>
                @if(!empty($predictions[$reservation->id]))
                @php $pred = $predictions[$reservation->id]; @endphp
                <div class="mt-3 p-2 rounded-lg text-xs
                    {{ $pred['risk_level'] === 'Eleve' ? 'bg-red-50 text-red-700' : ($pred['risk_level'] === 'Moyen' ? 'bg-yellow-50 text-yellow-700' : 'bg-green-50 text-green-700') }}">
                    <i class="fas fa-robot mr-1"></i>
                    <strong>IA :</strong> Risque d'annulation
                    <span class="font-bold">{{ $pred['risk_level'] }}</span>
                    ({{ $pred['probability'] }}%)
                </div>
                @endif
                <div class="flex flex-col gap-2 mt-4">
                    @if($reservation->status === 'pending' || $reservation->status === 'confirmed')
                        <a href="{{ route('payment.show', $reservation) }}"
                            class="bg-amber-600 text-white text-center text-sm px-4 py-2 rounded-lg hover:bg-amber-700 transition">
                            <i class="fas fa-credit-card mr-1"></i>Payer
                        </a>
                    @endif
                    @if(!in_array($reservation->status, ['cancelled']))
                        <a href="{{ route('reservations.request.create', $reservation) }}"
                            class="border border-blue-400 text-blue-600 text-center text-sm px-4 py-2 rounded-lg hover:bg-blue-50 transition">
                            <i class="fas fa-edit mr-1"></i>Modifier / Annuler
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-20 text-gray-400">
        <i class="fas fa-calendar-times text-5xl mb-4"></i>
        <p class="text-lg">Aucune réservation pour le moment.</p>
        <a href="{{ route('rooms.index') }}" class="mt-4 inline-block bg-amber-600 text-white px-6 py-2 rounded-lg hover:bg-amber-700 transition">
            Voir les chambres
        </a>
    </div>
    @endforelse

    {{ $reservations->links() }}
</div>
@endsection
