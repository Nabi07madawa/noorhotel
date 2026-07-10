@extends('layouts.app')

@section('title', 'Admin - Réservations')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-calendar-check text-amber-600 mr-2"></i>Gestion des réservations
        </h1>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-500 hover:text-amber-600 transition">
            <i class="fas fa-arrow-left mr-1"></i>Tableau de bord
        </a>
    </div>

    {{-- Filtres --}}
    <form method="GET" class="bg-white rounded-2xl shadow p-5 mb-6 flex flex-wrap gap-4">
        <select name="status" class="border rounded-xl px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
            <option value="">Tous les statuts</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Payée</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
        </select>
        <button type="submit" class="bg-amber-600 text-white px-5 py-2 rounded-xl text-sm hover:bg-amber-700 transition">
            <i class="fas fa-filter mr-1"></i>Filtrer
        </button>
    </form>

    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-gray-500">
                    <th class="px-5 py-4 font-semibold">#</th>
                    <th class="px-5 py-4 font-semibold">Client</th>
                    <th class="px-5 py-4 font-semibold">Chambre</th>
                    <th class="px-5 py-4 font-semibold">Arrivée</th>
                    <th class="px-5 py-4 font-semibold">Départ</th>
                    <th class="px-5 py-4 font-semibold">Total</th>
                    <th class="px-5 py-4 font-semibold">Statut</th>
                    <th class="px-5 py-4 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($reservations as $r)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4 text-gray-400">#{{ $r->id }}</td>
                    <td class="px-5 py-4">
                        <div class="font-semibold text-gray-800">{{ $r->user->name ?? '-' }}</div>
                        <div class="text-xs text-gray-400">{{ $r->user->email ?? '' }}</div>
                    </td>
                    <td class="px-5 py-4">{{ $r->room->name ?? '-' }}</td>
                    <td class="px-5 py-4">{{ \Carbon\Carbon::parse($r->check_in)->format('d/m/Y') }}</td>
                    <td class="px-5 py-4">{{ \Carbon\Carbon::parse($r->check_out)->format('d/m/Y') }}</td>
                    <td class="px-5 py-4 font-bold text-amber-600">{{ number_format($r->total_price, 0, ',', ' ') }} €</td>
                    <td class="px-5 py-4">
                        @php
                            $colors = ['pending' => 'yellow', 'confirmed' => 'green', 'paid' => 'blue', 'cancelled' => 'red'];
                            $labels = ['pending' => 'En attente', 'confirmed' => 'Confirmée', 'paid' => 'Payée', 'cancelled' => 'Annulée'];
                            $c = $colors[$r->status] ?? 'gray';
                        @endphp
                        <span class="px-2 py-1 rounded-full bg-{{ $c }}-100 text-{{ $c }}-700 text-xs font-semibold">
                            {{ $labels[$r->status] ?? $r->status }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <form action="{{ route('admin.reservations.updateStatus', $r) }}" method="POST" class="flex gap-1">
                            @csrf @method('PATCH')
                            <select name="status" class="border rounded-lg px-2 py-1 text-xs">
                                @foreach(['pending' => 'En attente', 'confirmed' => 'Confirmée', 'paid' => 'Payée', 'cancelled' => 'Annulée'] as $val => $lbl)
                                <option value="{{ $val }}" {{ $r->status == $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                            <button class="bg-amber-100 text-amber-700 px-2 py-1 rounded-lg text-xs hover:bg-amber-200 transition">
                                OK
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-gray-400">Aucune réservation</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $reservations->links() }}</div>
</div>
@endsection
