@extends('layouts.app')

@section('title', 'Paiement - CITECH')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Finaliser le paiement</h1>
            <p class="mt-2 text-gray-600">Complétez votre inscription à la formation</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Informations de l'inscription -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Détails de l'inscription</h2>
                
                <div class="space-y-4">
                    <div>
                        <h3 class="font-medium text-gray-900">Formation</h3>
                        <p class="text-gray-600">{{ $inscription->formation->nom }}</p>
                    </div>
                    
                    <div>
                        <h3 class="font-medium text-gray-900">Étudiant</h3>
                        <p class="text-gray-600">{{ $inscription->prenom }} {{ $inscription->nom }}</p>
                        <p class="text-sm text-gray-500">{{ $inscription->email }}</p>
                    </div>
                    
                    <div>
                        <h3 class="font-medium text-gray-900">Durée</h3>
                        <p class="text-gray-600">{{ $inscription->formation->duree_mois }} mois</p>
                    </div>
                    
                    <div>
                        <h3 class="font-medium text-gray-900">Date d'inscription</h3>
                        <p class="text-gray-600">{{ $inscription->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Récapitulatif financier -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Récapitulatif financier</h2>
                
                @php
                    $prixTotal = $inscription->formation->prix;
                    $montantPaye = $inscription->montant_paye ?? 0;
                    $montantRestant = $prixTotal - $montantPaye;
                @endphp
                
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Prix total de la formation</span>
                        <span class="font-medium">{{ number_format($prixTotal, 0, ',', ' ') }} FCFA</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Montant déjà payé</span>
                        <span class="font-medium text-green-600">{{ number_format($montantPaye, 0, ',', ' ') }} FCFA</span>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="flex justify-between text-lg font-semibold">
                        <span class="text-gray-900">Montant restant à payer</span>
                        <span class="text-red-600">{{ number_format($montantRestant, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>

                @if($montantRestant > 0)
                <!-- Options de paiement -->
                <div class="mt-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Options de paiement</h3>
                    
                    <form action="{{ route('inscriptions.process-payment', $inscription) }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <!-- Montant à payer -->
                        <div>
                            <label for="montant" class="block text-sm font-medium text-gray-700 mb-2">
                                Montant à payer (FCFA)
                            </label>
                            <input type="number" 
                                   id="montant" 
                                   name="montant" 
                                   min="1000" 
                                   max="{{ $montantRestant }}" 
                                   value="{{ $montantRestant }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   required>
                            <p class="text-sm text-gray-500 mt-1">
                                Minimum: 1 000 FCFA - Maximum: {{ number_format($montantRestant, 0, ',', ' ') }} FCFA
                            </p>
                        </div>

                        <!-- Méthode de paiement -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Méthode de paiement
                            </label>
                            <div class="space-y-2">
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                                    <input type="radio" name="methode_paiement" value="mtn_money" class="mr-3" checked>
                                    <div class="flex items-center">
                                        <span class="font-medium text-yellow-600">MTN Money</span>
                                        <span class="ml-2 text-sm text-gray-500">(Mobile Money)</span>
                                    </div>
                                </label>
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                                    <input type="radio" name="methode_paiement" value="moov_money" class="mr-3">
                                    <div class="flex items-center">
                                        <span class="font-medium text-blue-600">MOOV Money</span>
                                        <span class="ml-2 text-sm text-gray-500">(Mobile Money)</span>
                                    </div>
                                </label>
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                                    <input type="radio" name="methode_paiement" value="celtis" class="mr-3">
                                    <div class="flex items-center">
                                        <span class="font-medium text-green-600">Celtis</span>
                                        <span class="ml-2 text-sm text-gray-500">(Mobile Money)</span>
                                    </div>
                                </label>
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                                    <input type="radio" name="methode_paiement" value="carte_bancaire" class="mr-3">
                                    <div class="flex items-center">
                                        <span class="font-medium text-gray-700">Carte bancaire</span>
                                        <span class="ml-2 text-sm text-gray-500">(Visa, Mastercard)</span>
                                    </div>
                                </label>
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                                    <input type="radio" name="methode_paiement" value="virement" class="mr-3">
                                    <div class="flex items-center">
                                        <span class="font-medium text-gray-700">Virement bancaire</span>
                                        <span class="ml-2 text-sm text-gray-500">(Transfert direct)</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-6">
                            <button type="submit" 
                                    class="flex-1 bg-blue-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transition">
                                Procéder au paiement
                            </button>
                            <a href="{{ route('profile.inscriptions') }}" 
                               class="flex-1 bg-gray-200 text-gray-800 py-3 px-6 rounded-lg font-semibold hover:bg-gray-300 transition text-center">
                                Retour aux inscriptions
                            </a>
                        </div>
                    </form>
                </div>
                @else
                <!-- Paiement complet -->
                <div class="mt-8 text-center">
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        <strong>✅ Paiement complet !</strong>
                        <p class="mt-2">Votre inscription est entièrement payée.</p>
                    </div>
                    <a href="{{ route('profile.inscriptions') }}" 
                       class="mt-4 inline-block bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700 transition">
                        Retour aux inscriptions
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Informations importantes -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="text-lg font-medium text-blue-900 mb-3">Informations importantes</h3>
            <ul class="text-sm text-blue-800 space-y-2">
                <li>• Les paiements sont sécurisés et traités en temps réel</li>
                <li>• Vous recevrez une confirmation par email après le paiement</li>
                <li>• En cas de problème, contactez notre support au +225 XX XX XX XX</li>
                <li>• Les paiements partiels sont acceptés (minimum 1 000 FCFA)</li>
            </ul>
        </div>
    </div>
</div>
@endsection
