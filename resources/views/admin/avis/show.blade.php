@extends('layouts.admin')

@section('title', 'Détails Avis - CITECH Admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Avis de {{ $avi->nom }}</h1>
    <div class="space-x-2">
        <a href="{{ route('admin.avis.edit', $avi) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
            Modifier
        </a>
        <a href="{{ route('admin.avis.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
            Retour
        </a>
    </div>
</div>

<div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <div class="px-4 py-5 sm:px-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Détails de l'avis</h3>
        <p class="mt-1 max-w-2xl text-sm text-gray-500">Informations complètes sur cet avis client.</p>
    </div>
    <div class="border-t border-gray-200">
        <dl>
            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Nom du client</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $avi->nom }}</dd>
            </div>
            <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Formation</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $avi->formation }}</dd>
            </div>
            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Note</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div class="flex items-center">
                        <div class="flex mr-2">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= $avi->note ? 'text-yellow-400' : 'text-gray-300' }}" 
                                     fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <span class="text-sm text-gray-600">({{ $avi->note }}/5)</span>
                    </div>
                </dd>
            </div>
            <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Statut</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $avi->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $avi->active ? 'Actif' : 'Inactif' }}
                    </span>
                </dd>
            </div>
            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Commentaire</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                    <div class="bg-gray-100 p-4 rounded-lg">
                        <p class="italic">"{{ $avi->commentaire }}"</p>
                    </div>
                </dd>
            </div>
            <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Date de création</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $avi->created_at->format('d/m/Y à H:i') }}</dd>
            </div>
            <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                <dt class="text-sm font-medium text-gray-500">Dernière modification</dt>
                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $avi->updated_at->format('d/m/Y à H:i') }}</dd>
            </div>
        </dl>
    </div>
</div>

<!-- Actions -->
<div class="mt-6 flex justify-end space-x-3">
    @if(!$avi->active)
        <form action="{{ route('admin.avis.update', $avi) }}" method="POST" class="inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="nom" value="{{ $avi->nom }}">
            <input type="hidden" name="formation" value="{{ $avi->formation }}">
            <input type="hidden" name="commentaire" value="{{ $avi->commentaire }}">
            <input type="hidden" name="note" value="{{ $avi->note }}">
            <input type="hidden" name="active" value="1">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                Activer
            </button>
        </form>
    @else
        <form action="{{ route('admin.avis.update', $avi) }}" method="POST" class="inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="nom" value="{{ $avi->nom }}">
            <input type="hidden" name="formation" value="{{ $avi->formation }}">
            <input type="hidden" name="commentaire" value="{{ $avi->commentaire }}">
            <input type="hidden" name="note" value="{{ $avi->note }}">
            <input type="hidden" name="active" value="0">
            <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700">
                Désactiver
            </button>
        </form>
    @endif
    
    <form action="{{ route('admin.avis.destroy', $avi) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet avis ?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
            Supprimer
        </button>
    </form>
</div>
@endsection