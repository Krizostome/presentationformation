@extends('layouts.admin')

@section('title', 'Modifier Formation - CITECH Admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Modifier la formation</h1>
</div>

<div class="bg-white shadow sm:rounded-lg">
    <form action="{{ route('admin.formations.update', $formation) }}" method="POST" class="space-y-6 p-6">
        @csrf
        @method('PUT')
        
        <div>
            <label for="nom" class="block text-sm font-medium text-gray-700">Nom de la formation</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom', $formation->nom) }}" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            @error('nom')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" rows="4" 
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>{{ old('description', $formation->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="duree_mois" class="block text-sm font-medium text-gray-700">Durée (mois)</label>
                <input type="number" name="duree_mois" id="duree_mois" value="{{ old('duree_mois', $formation->duree_mois) }}" min="1"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                @error('duree_mois')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="prix" class="block text-sm font-medium text-gray-700">Prix (FCFA)</label>
                <input type="number" name="prix" id="prix" value="{{ old('prix', $formation->prix) }}" min="0" step="0.01"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                @error('prix')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="objectifs" class="block text-sm font-medium text-gray-700">Objectifs</label>
            <textarea name="objectifs" id="objectifs" rows="3" 
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>{{ old('objectifs', $formation->objectifs) }}</textarea>
            @error('objectifs')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="debouches" class="block text-sm font-medium text-gray-700">Débouchés</label>
            <textarea name="debouches" id="debouches" rows="3" 
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>{{ old('debouches', $formation->debouches) }}</textarea>
            @error('debouches')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center">
            <input type="checkbox" name="active" id="active" value="1" {{ old('active', $formation->active) ? 'checked' : '' }}
                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
            <label for="active" class="ml-2 block text-sm text-gray-900">Formation active</label>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.formations.show', $formation) }}" 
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