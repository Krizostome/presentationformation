@extends('layouts.app')

@section('title', 'Inscription - ' . $formation->nom)

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Inscription à {{ $formation->nom }}</h1>

        <form action="{{ route('inscriptions.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="formation_id" value="{{ $formation->id }}">

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                    <input type="text" name="nom" required 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                    <input type="text" name="prenom" required 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" name="email" required 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone *</label>
                    <input type="tel" name="telephone" required 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de naissance *</label>
                    <input type="date" name="date_naissance" required 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Niveau d'étude *</label>
                <select name="niveau_etude" required 
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Sélectionnez votre niveau</option>
                    <option value="BEPC">BEPC</option>
                    <option value="BAC">BAC</option>
                    <option value="BAC+2">BAC+2</option>
                    <option value="BAC+3">BAC+3</option>
                    <option value="BAC+5">BAC+5 et plus</option>
                </select>
            </div>

            <div class="bg-gray-50 p-4 rounded-md">
                <h3 class="font-medium text-gray-900 mb-2">Récapitulatif</h3>
                <p class="text-sm text-gray-600">Formation: {{ $formation->nom }}</p>
                <p class="text-sm text-gray-600">Durée: {{ $formation->duree_mois }} mois</p>
                <p class="text-lg font-bold text-blue-600">Prix: {{ number_format($formation->prix, 0, ',', ' ') }} FCFA</p>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 text-white py-3 px-4 rounded-md hover:bg-blue-700 font-medium">
                Procéder au paiement
            </button>
        </form>
    </div>
</div>
@endsection