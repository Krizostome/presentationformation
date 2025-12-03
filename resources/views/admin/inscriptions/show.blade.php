@extends('layouts.admin')

@section('title', 'Détails Inscription - CITECH Admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Détails de l'inscription</h1>
    <div class="space-x-2">
        <a href="{{ route('admin.inscriptions.edit', $inscription) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
            Modifier
        </a>
        <a href="{{ route('admin.inscriptions.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
            Retour
        </a>
    </div>
</div>

<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Informations personnelles</h3>
    </div>
    <div class="px-6 py-4 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nom</label>
                <p class="mt-1 text-sm text-gray-900">{{ $inscription->nom }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Prénom</label>
                <p class="mt-1 text-sm text-gray-900">{{ $inscription->prenom }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <p class="mt-1 text-sm text-gray-900">{{ $inscription->email }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                <p class="mt-1 text-sm text-gray-900">{{ $inscription->telephone }}</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white shadow rounded-lg mt-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Formation et paiement</h3>
    </div>
    <div class="px-6 py-4 space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Formation</label>
            <p class="mt-1 text-sm text-gray-900">{{ $inscription->formation->nom }}</p>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Prix formation</label>
                <p class="mt-1 text-sm text-gray-900">{{ number_format($inscription->formation->prix, 0, ',', ' ') }} FCFA</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Montant payé</label>
                <p class="mt-1 text-sm text-gray-900">{{ number_format($inscription->montant_paye ?? 0, 0, ',', ' ') }} FCFA</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Statut</label>
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                    @if($inscription->statut === 'confirmee') bg-green-100 text-green-800
                    @elseif($inscription->statut === 'en_attente') bg-yellow-100 text-yellow-800
                    @else bg-red-100 text-red-800 @endif">
                    {{ ucfirst(str_replace('_', ' ', $inscription->statut)) }}
                </span>
            </div>
        </div>
    </div>
</div>
@endsection