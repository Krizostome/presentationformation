@extends('layouts.admin')

@section('title', 'Nouveau Module - CITECH Admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Nouveau Module</h1>
</div>

<div class="bg-white shadow sm:rounded-lg">
    <form action="{{ route('admin.modules.store') }}" method="POST" class="space-y-6 p-6">
        @csrf
        
        <div>
            <label for="formation_id" class="block text-sm font-medium text-gray-700">Formation</label>
            <select name="formation_id" id="formation_id" 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                <option value="">Sélectionner une formation</option>
                @foreach($formations as $formation)
                    <option value="{{ $formation->id }}" {{ old('formation_id') == $formation->id ? 'selected' : '' }}>
                        {{ $formation->nom }}
                    </option>
                @endforeach
            </select>
            @error('formation_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nom" class="block text-sm font-medium text-gray-700">Nom du module</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom') }}" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            @error('nom')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" rows="4" 
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="duree_heures" class="block text-sm font-medium text-gray-700">Durée (heures)</label>
            <input type="number" name="duree_heures" id="duree_heures" value="{{ old('duree_heures') }}" min="1"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            @error('duree_heures')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.modules.index') }}" 
               class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                Annuler
            </a>
            <button type="submit" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Créer
            </button>
        </div>
    </form>
</div>
@endsection