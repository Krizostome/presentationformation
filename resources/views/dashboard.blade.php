@extends('layouts.app')

@section('title', 'Tableau de bord - CITECH')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Message de bienvenue -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-2">Bienvenue, {{ Auth::user()->name }} !</h1>
                <p class="text-gray-600">Découvrez nos formations et gérez vos inscriptions depuis votre tableau de bord.</p>
            </div>
        </div>

        <!-- Mes inscriptions (si l'utilisateur en a) -->
        @if($userInscriptions && $userInscriptions->count() > 0)
        <div class="bg-white shadow sm:rounded-lg mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Mes Formations</h2>
            </div>
            <div class="px-6 py-4">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($userInscriptions as $inscription)
                    <div class="border rounded-lg p-4">
                        <h3 class="font-semibold text-gray-900">{{ $inscription->formation->nom }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($inscription->formation->description, 100) }}</p>
                        
                        <div class="mt-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($inscription->statut === 'confirmee') bg-green-100 text-green-800
                                @elseif($inscription->statut === 'en_attente') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $inscription->statut)) }}
                            </span>
                        </div>

                        @php
                            $restant = $inscription->formation->prix - ($inscription->montant_paye ?? 0);
                        @endphp
                        
                        @if($restant > 0)
                            <div class="mt-3">
                                <p class="text-sm text-gray-600">Restant: <span class="font-semibold text-red-600">{{ number_format($restant, 0, ',', ' ') }} FCFA</span></p>
                                <a href="{{ route('inscriptions.paiement', $inscription) }}" 
                                   class="mt-2 inline-block bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                    Payer
                                </a>
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('profile.edit') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Voir tous les détails →
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Toutes les formations disponibles -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Formations Disponibles</h2>
                <p class="mt-1 text-sm text-gray-600">Découvrez toutes nos formations professionnelles</p>
            </div>
            <div class="px-6 py-4">
                @if($formations && $formations->count() > 0)
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($formations as $formation)
                        <div class="border rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
                            @if($formation->image)
                                <img src="{{ asset('storage/' . $formation->image) }}" alt="{{ $formation->nom }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                            @endif
                            
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $formation->nom }}</h3>
                                <p class="text-gray-600 text-sm mb-3">{{ Str::limit($formation->description, 120) }}</p>
                                
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-sm text-gray-500">{{ $formation->duree_mois }} mois</span>
                                    <span class="text-lg font-bold text-blue-600">{{ number_format($formation->prix, 0, ',', ' ') }} FCFA</span>
                                </div>
                                
                                <div class="flex gap-2">
                                    <a href="{{ route('formations.show', $formation) }}" 
                                       class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded hover:bg-blue-700 transition text-sm">
                                        Voir détails
                                    </a>
                                    <a href="{{ route('inscriptions.create', $formation) }}" 
                                       class="flex-1 bg-green-600 text-white text-center py-2 px-4 rounded hover:bg-green-700 transition text-sm">
                                        S'inscrire
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune formation disponible</h3>
                        <p class="mt-1 text-sm text-gray-500">Les formations seront bientôt disponibles.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

