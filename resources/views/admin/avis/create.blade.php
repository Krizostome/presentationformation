@extends('layouts.admin')

@section('title', 'Nouvel Avis - CITECH Admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Créer un nouvel avis</h1>
</div>

<div class="bg-white shadow sm:rounded-lg">
    <form action="{{ route('admin.avis.store') }}" method="POST" class="space-y-6 p-6">
        @csrf
        
        <div>
            <label for="nom" class="block text-sm font-medium text-gray-700">Nom du client</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom') }}" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            @error('nom')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="formation" class="block text-sm font-medium text-gray-700">Formation</label>
            <input type="text" name="formation" id="formation" value="{{ old('formation') }}" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            @error('formation')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="commentaire" class="block text-sm font-medium text-gray-700">Commentaire</label>
            <textarea name="commentaire" id="commentaire" rows="4" 
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>{{ old('commentaire') }}</textarea>
            @error('commentaire')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="note" class="block text-sm font-medium text-gray-700">Note</label>
            <select name="note" id="note" 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                <option value="">Choisir une note</option>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ old('note') == $i ? 'selected' : '' }}>
                        {{ $i }} étoile{{ $i > 1 ? 's' : '' }}
                    </option>
                @endfor
            </select>
            @error('note')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="flex items-center">
                <input type="checkbox" name="active" value="1" 
                       {{ old('active', true) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                <span class="ml-2 text-sm text-gray-700">Avis actif (visible sur le site)</span>
            </label>
            @error('active')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.avis.index') }}" 
               class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                Annuler
            </a>
            <button type="submit" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Créer l'avis
            </button>
        </div>
    </form>
</div>
@endsection