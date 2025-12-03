@extends('layouts.app')

@section('title', 'Mes Inscriptions - CITECH')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Mes Inscriptions</h1>
            <p class="mt-2 text-gray-600">Suivez vos formations et vos paiements</p>
        </div>

        @if($inscriptions->count() > 0)
            <div class="grid gap-6">
                @foreach($inscriptions as $inscription)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900">{{ $inscription->formation->nom }}</h3>
                                <p class="text-gray-600 mt-1">{{ $inscription->formation->description }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                @if($inscription->statut === 'confirmee') bg-green-100 text-green-800
                                @elseif($inscription->statut === 'en_attente') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $inscription->statut)) }}
                            </span>
                        </div>

                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <h4 class="font-medium text-gray-900 mb-2">Informations de formation</h4>
                                <div class="space-y-1 text-sm text-gray-600">
                                    <p><span class="font-medium">Durée:</span> {{ $inscription->formation->duree_mois }} mois</p>
                                    <p><span class="font-medium">Prix total:</span> {{ number_format($inscription->formation->prix, 0, ',', ' ') }} FCFA</p>
                                    <p><span class="font-medium">Date d'inscription:</span> {{ $inscription->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>

                            <div>
                                <h4 class="font-medium text-gray-900 mb-2">Informations de paiement</h4>
                                <div class="space-y-1 text-sm text-gray-600">
                                    <p><span class="font-medium">Montant payé:</span> {{ number_format($inscription->montant_paye ?? 0, 0, ',', ' ') }} FCFA</p>
                                    @php
                                        $restant = $inscription->formation->prix - ($inscription->montant_paye ?? 0);
                                    @endphp
                                    <p><span class="font-medium">Montant restant:</span> 
                                        <span class="@if($restant > 0) text-red-600 font-semibold @else text-green-600 font-semibold @endif">
                                            {{ number_format($restant, 0, ',', ' ') }} FCFA
                                        </span>
                                    </p>
                                    @if($restant > 0)
                                        <p class="text-orange-600 font-medium">⚠️ Paiement incomplet</p>
                                    @else
                                        <p class="text-green-600 font-medium">✅ Paiement complet</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($restant > 0)
                        <div class="border-t pt-4">
                            <a href="{{ route('inscriptions.paiement', $inscription) }}" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                                Compléter le paiement
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="mx-auto h-12 w-12 text-gray-400">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune inscription</h3>
                <p class="mt-1 text-sm text-gray-500">Vous n'avez pas encore d'inscription à une formation.</p>
                <div class="mt-6">
                    <a href="{{ route('formations.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        Découvrir nos formations
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection