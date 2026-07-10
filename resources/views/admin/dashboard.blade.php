@extends('layouts.app')

@section('title', 'Admin - Tableau de bord')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">
        <i class="fas fa-tachometer-alt text-amber-600 mr-2"></i>Tableau de bord Admin
    </h1>

    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        @foreach([
            ['fas fa-bed', 'Chambres', $stats['rooms'] ?? 0, 'bg-blue-500'],
            ['fas fa-calendar-check', 'Réservations', $stats['reservations'] ?? 0, 'bg-green-500'],
            ['fas fa-users', 'Clients', $stats['users'] ?? 0, 'bg-purple-500'],
            ['fas fa-euro-sign', 'Revenus', number_format($stats['revenue'] ?? 0, 0, ',', ' ') . ' €', 'bg-amber-500'],
        ] as [$icon, $label, $value, $color])
        <div class="bg-white rounded-2xl shadow p-6 flex items-center gap-4">
            <div class="w-14 h-14 {{ $color }} rounded-xl flex items-center justify-center text-white text-2xl">
                <i class="{{ $icon }}"></i>
            </div>
            <div>
                <div class="text-2xl font-bold text-gray-800">{{ $value }}</div>
                <div class="text-sm text-gray-500">{{ $label }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Navigation admin --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <a href="{{ route('admin.rooms.index') }}" class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition group">
            <i class="fas fa-bed text-3xl text-blue-500 mb-3 group-hover:scale-110 transition"></i>
            <h3 class="font-bold text-gray-800">Gérer les chambres</h3>
            <p class="text-sm text-gray-500 mt-1">Ajouter, modifier, supprimer des chambres</p>
        </a>
        <a href="{{ route('admin.reservations.index') }}" class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition group">
            <i class="fas fa-calendar-check text-3xl text-green-500 mb-3 group-hover:scale-110 transition"></i>
            <h3 class="font-bold text-gray-800">Gérer les réservations</h3>
            <p class="text-sm text-gray-500 mt-1">Voir et gérer toutes les réservations</p>
        </a>
        <a href="{{ route('admin.users.index') }}" class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition group">
            <i class="fas fa-users text-3xl text-purple-500 mb-3 group-hover:scale-110 transition"></i>
            <h3 class="font-bold text-gray-800">Gérer les clients</h3>
            <p class="text-sm text-gray-500 mt-1">Liste et gestion des comptes clients</p>
        </a>
        <a href="{{ route('admin.requests.index') }}" class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition group relative">
            <i class="fas fa-inbox text-3xl text-red-500 mb-3 group-hover:scale-110 transition"></i>
            <h3 class="font-bold text-gray-800">Demandes clients</h3>
            <p class="text-sm text-gray-500 mt-1">Modifications et annulations à traiter</p>
            @php $pending = \App\Models\ReservationRequest::where('status','pending')->count(); @endphp
            @if($pending > 0)
            <span class="absolute top-3 right-3 bg-red-500 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center">{{ $pending }}</span>
            @endif
        </a>
    </div>

    {{-- Dernières réservations --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Dernières réservations</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-3 font-semibold">Client</th>
                        <th class="pb-3 font-semibold">Chambre</th>
                        <th class="pb-3 font-semibold">Arrivée</th>
                        <th class="pb-3 font-semibold">Départ</th>
                        <th class="pb-3 font-semibold">Montant</th>
                        <th class="pb-3 font-semibold">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($latestReservations ?? [] as $r)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3">{{ $r->user->name ?? '-' }}</td>
                        <td class="py-3">{{ $r->room->name ?? '-' }}</td>
                        <td class="py-3">{{ \Carbon\Carbon::parse($r->check_in)->format('d/m/Y') }}</td>
                        <td class="py-3">{{ \Carbon\Carbon::parse($r->check_out)->format('d/m/Y') }}</td>
                        <td class="py-3 font-semibold">{{ number_format($r->total_price, 0, ',', ' ') }} €</td>
                        <td class="py-3">
                            @php
                                $colors = ['pending' => 'yellow', 'confirmed' => 'green', 'paid' => 'blue', 'cancelled' => 'red'];
                                $labels = ['pending' => 'En attente', 'confirmed' => 'Confirmée', 'paid' => 'Payée', 'cancelled' => 'Annulée'];
                                $c = $colors[$r->status] ?? 'gray';
                            @endphp
                            <span class="px-2 py-1 rounded-full bg-{{ $c }}-100 text-{{ $c }}-700 text-xs font-semibold">
                                {{ $labels[$r->status] ?? $r->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-8 text-center text-gray-400">Aucune réservation</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
