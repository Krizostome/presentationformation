@extends('layouts.admin')

@section('title', 'Gestion des Formations - CITECH Admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Gestion des Formations</h1>
    <a href="{{ route('admin.formations.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
        Nouvelle Formation
    </a>
</div>

<div class="bg-white shadow overflow-hidden sm:rounded-md">
    <ul class="divide-y divide-gray-200">
        @forelse($formations as $formation)
        <li>
            <div class="px-4 py-4 flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-blue-600 truncate">
                            {{ $formation->nom }}
                        </p>
                        <div class="ml-2 flex-shrink-0 flex">
                            <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $formation->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $formation->active ? 'Active' : 'Inactive' }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-2 sm:flex sm:justify-between">
                        <div class="sm:flex">
                            <p class="flex items-center text-sm text-gray-500">
                                Durée: {{ $formation->duree_mois }} mois | Prix: {{ number_format($formation->prix, 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                        <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                            <p>{{ $formation->inscriptions_count }} inscriptions</p>
                        </div>
                    </div>
                </div>
                <div class="ml-4 flex space-x-2">
                    <a href="{{ route('admin.formations.show', $formation) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                    <a href="{{ route('admin.formations.edit', $formation) }}" class="text-green-600 hover:text-green-900">Modifier</a>
                    <form action="{{ route('admin.formations.destroy', $formation) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                    </form>
                </div>
            </div>
        </li>
        @empty
        <li class="px-4 py-4 text-center text-gray-500">
            Aucune formation trouvée.
        </li>
        @endforelse
    </ul>
</div>

<div class="mt-6">
    {{ $formations->links() }}
</div>
@endsection

