@extends('layouts.app')

@section('title', 'Admin - Demandes clients')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                <i class="fas fa-inbox text-amber-600 mr-2"></i>Demandes clients
            </h1>
            @if($pendingCount > 0)
            <span class="mt-1 inline-block bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded-full">
                {{ $pendingCount }} demande(s) en attente
            </span>
            @endif
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-500 hover:text-amber-600 transition">
            <i class="fas fa-arrow-left mr-1"></i>Tableau de bord
        </a>
    </div>

    <div class="space-y-5">
        @forelse($requests as $req)
        <div class="bg-white rounded-2xl shadow overflow-hidden">
            <div class="p-6">

                {{-- En-tête --}}
                <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-amber-100 flex items-center justify-center text-amber-700 font-bold text-lg flex-shrink-0">
                            {{ strtoupper(substr($req->user->name ?? 'C', 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-bold text-gray-800">{{ $req->user->name ?? '-' }}</div>
                            <div class="text-xs text-gray-400">{{ $req->user->email ?? '' }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        {{-- Type --}}
                        @if($req->type === 'modification')
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">
                            <i class="fas fa-edit mr-1"></i>Modification
                        </span>
                        @else
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">
                            <i class="fas fa-times-circle mr-1"></i>Annulation
                        </span>
                        @endif
                        {{-- Statut --}}
                        @php
                            $sc = ['pending' => 'yellow', 'approved' => 'green', 'rejected' => 'red'];
                            $sl = ['pending' => 'En attente', 'approved' => 'Approuvée', 'rejected' => 'Refusée'];
                            $c = $sc[$req->status] ?? 'gray';
                        @endphp
                        <span class="bg-{{ $c }}-100 text-{{ $c }}-700 px-3 py-1 rounded-full text-xs font-bold">
                            {{ $sl[$req->status] ?? $req->status }}
                        </span>
                        <span class="text-xs text-gray-400">{{ $req->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                {{-- Détails réservation --}}
                <div class="bg-gray-50 rounded-xl p-4 mb-4 grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                    <div>
                        <div class="text-xs text-gray-400 mb-1">Chambre</div>
                        <div class="font-semibold text-gray-800">{{ $req->reservation->room->name ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400 mb-1">Dates actuelles</div>
                        <div class="font-semibold text-gray-800">
                            {{ \Carbon\Carbon::parse($req->reservation->check_in)->format('d/m/Y') }}
                            → {{ \Carbon\Carbon::parse($req->reservation->check_out)->format('d/m/Y') }}
                        </div>
                    </div>
                    @if($req->type === 'modification' && $req->new_check_in)
                    <div>
                        <div class="text-xs text-gray-400 mb-1">Nouvelles dates demandées</div>
                        <div class="font-semibold text-blue-600">
                            {{ \Carbon\Carbon::parse($req->new_check_in)->format('d/m/Y') }}
                            → {{ \Carbon\Carbon::parse($req->new_check_out)->format('d/m/Y') }}
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Motif --}}
                <div class="mb-4">
                    <div class="text-xs text-gray-400 mb-1 font-semibold">Motif du client</div>
                    <p class="text-gray-700 text-sm bg-amber-50 rounded-xl px-4 py-3 border border-amber-100">
                        "{{ $req->reason }}"
                    </p>
                </div>

                {{-- Note admin existante --}}
                @if($req->admin_note)
                <div class="mb-4 bg-gray-100 rounded-xl px-4 py-3">
                    <div class="text-xs text-gray-400 mb-1 font-semibold">Note admin</div>
                    <p class="text-gray-700 text-sm">{{ $req->admin_note }}</p>
                </div>
                @endif

                {{-- Actions si en attente --}}
                @if($req->status === 'pending')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5 border-t pt-5">

                    {{-- Approuver --}}
                    <form action="{{ route('admin.requests.approve', $req) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Note (optionnelle)</label>
                            <input type="text" name="admin_note" placeholder="Message pour le client..."
                                class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-green-500 focus:border-green-500">
                        </div>
                        <button type="submit"
                            class="w-full bg-green-500 text-white py-3 rounded-xl font-bold hover:bg-green-600 transition"
                            onclick="return confirm('Approuver cette demande ?')">
                            <i class="fas fa-check mr-2"></i>Approuver
                        </button>
                    </form>

                    {{-- Refuser --}}
                    <form action="{{ route('admin.requests.reject', $req) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Raison du refus <span class="text-red-500">*</span></label>
                            <input type="text" name="admin_note" required placeholder="Expliquez le refus..."
                                class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500">
                        </div>
                        <button type="submit"
                            class="w-full bg-red-500 text-white py-3 rounded-xl font-bold hover:bg-red-600 transition"
                            onclick="return confirm('Refuser cette demande ?')">
                            <i class="fas fa-times mr-2"></i>Refuser
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center py-20 text-gray-400">
            <i class="fas fa-inbox text-5xl mb-4"></i>
            <p class="text-lg">Aucune demande pour le moment.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $requests->links() }}</div>
</div>
@endsection
