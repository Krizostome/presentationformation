@extends('layouts.admin')

@section('title', 'Modifier Inscription - CITECH Admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Modifier l'inscription</h1>
    <a href="{{ route('admin.inscriptions.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
        Retour
    </a>
</div>

<div class="bg-white shadow rounded-lg">
    <form action="{{ route('admin.inscriptions.update', $inscription) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label for="nom" class="block text-sm font-medium text-gray-700">Nom</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $inscription->nom) }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('nom')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="prenom" class="block text-sm font-medium text-gray-700">Prénom</label>
                <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $inscription->prenom) }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('prenom')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $inscription->email) }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="telephone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $inscription->telephone) }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('telephone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="formation_id" class="block text-sm font-medium text-gray-700">Formation</label>
                <select name="formation_id" id="formation_id" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @foreach($formations as $formation)
                        <option value="{{ $formation->id }}" {{ old('formation_id', $inscription->formation_id) == $formation->id ? 'selected' : '' }}>
                            {{ $formation->nom }}
                        </option>
                    @endforeach
                </select>
                @error('formation_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="montant_paye" class="block text-sm font-medium text-gray-700">Montant payé</label>
                <input type="number" name="montant_paye" id="montant_paye" value="{{ old('montant_paye', $inscription->montant_paye) }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('montant_paye')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="col-span-2">
                <label for="statut" class="block text-sm font-medium text-gray-700">Statut</label>
                <select name="statut" id="statut" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="en_attente" {{ old('statut', $inscription->statut) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="confirmee" {{ old('statut', $inscription->statut) == 'confirmee' ? 'selected' : '' }}>Confirmée</option>
                    <option value="annulee" {{ old('statut', $inscription->statut) == 'annulee' ? 'selected' : '' }}>Annulée</option>
                </select>
                @error('statut')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.inscriptions.index') }}" 
               class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                Annuler
            </a>
            <button type="submit" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection