@extends('layouts.app')

@section('title', 'Mon Profil - CITECH')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <!-- Informations personnelles -->
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">
                            Informations du profil
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Mettez à jour les informations de votre profil et votre adresse e-mail.
                        </p>
                    </header>

                    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                        @csrf
                        @method('patch')

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
                            <input id="name" name="name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input id="email" name="email" type="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Sauvegarder</button>

                            @if (session('status') === 'profile-updated')
                                <p class="text-sm text-green-600">Sauvegardé.</p>
                            @endif
                        </div>
                    </form>
                </section>
            </div>
        </div>

        <!-- Modification du mot de passe -->
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">
                            Modifier le mot de passe
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester sécurisé.
                        </p>
                    </header>

                    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                        @csrf
                        @method('put')

                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700">Mot de passe actuel</label>
                            <input id="current_password" name="current_password" type="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" autocomplete="current-password" />
                            @error('current_password', 'updatePassword')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Nouveau mot de passe</label>
                            <input id="password" name="password" type="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" autocomplete="new-password" />
                            @error('password', 'updatePassword')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmer le mot de passe</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" autocomplete="new-password" />
                            @error('password_confirmation', 'updatePassword')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Sauvegarder</button>

                            @if (session('status') === 'password-updated')
                                <p class="text-sm text-green-600">Mot de passe mis à jour.</p>
                            @endif
                        </div>
                    </form>
                </section>
            </div>
        </div>

        <!-- Mes Inscriptions et Paiements -->
        @if($inscriptions && $inscriptions->count() > 0)
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Mes Formations et Paiements</h3>
                <p class="mt-1 text-sm text-gray-600">Suivez vos formations et l'état de vos paiements</p>
            </div>
            <div class="px-6 py-4">
                <div class="space-y-6">
                    @foreach($inscriptions as $inscription)
                    <div class="border rounded-lg p-6 bg-gray-50">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="text-xl font-semibold text-gray-900">{{ $inscription->formation->nom }}</h4>
                                <p class="text-gray-600 mt-1">{{ $inscription->formation->description }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                @if($inscription->statut === 'confirmee') bg-green-100 text-green-800
                                @elseif($inscription->statut === 'en_attente') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $inscription->statut)) }}
                            </span>
                        </div>

                        <div class="grid md:grid-cols-3 gap-6">
                            <!-- Informations personnelles -->
                            <div>
                                <h5 class="font-medium text-gray-900 mb-3">Mes informations</h5>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><span class="font-medium">Nom complet:</span> {{ $inscription->prenom }} {{ $inscription->nom }}</p>
                                    <p><span class="font-medium">Email:</span> {{ $inscription->email }}</p>
                                    <p><span class="font-medium">Téléphone:</span> {{ $inscription->telephone }}</p>
                                    <p><span class="font-medium">Niveau d'étude:</span> {{ $inscription->niveau_etude }}</p>
                                    <p><span class="font-medium">Date d'inscription:</span> {{ $inscription->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>

                            <!-- Informations de formation -->
                            <div>
                                <h5 class="font-medium text-gray-900 mb-3">Formation</h5>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><span class="font-medium">Durée:</span> {{ $inscription->formation->duree_mois }} mois</p>
                                    <p><span class="font-medium">Prix total:</span> {{ number_format($inscription->formation->prix, 0, ',', ' ') }} FCFA</p>
                                    <p><span class="font-medium">Type:</span> {{ ucfirst(str_replace('_', ' ', $inscription->type_inscription)) }}</p>
                                </div>
                            </div>

                            <!-- Informations de paiement -->
                            <div>
                                <h5 class="font-medium text-gray-900 mb-3">État des paiements</h5>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><span class="font-medium">Montant payé:</span> 
                                        <span class="text-green-600 font-semibold">{{ number_format($inscription->montant_paye ?? 0, 0, ',', ' ') }} FCFA</span>
                                    </p>
                                    @php
                                        $restant = $inscription->formation->prix - ($inscription->montant_paye ?? 0);
                                    @endphp
                                    <p><span class="font-medium">Montant restant:</span> 
                                        <span class="@if($restant > 0) text-red-600 font-semibold @else text-green-600 font-semibold @endif">
                                            {{ number_format($restant, 0, ',', ' ') }} FCFA
                                        </span>
                                    </p>
                                    <div class="mt-3">
                                        @if($restant > 0)
                                            <div class="flex items-center text-orange-600">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                </svg>
                                                <span class="font-medium">Paiement incomplet</span>
                                            </div>
                                            <a href="{{ route('inscriptions.paiement', $inscription) }}" 
                                               class="mt-2 inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition text-sm">
                                                Compléter le paiement
                                            </a>
                                        @else
                                            <div class="flex items-center text-green-600">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                <span class="font-medium">Paiement complet</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-6 py-8 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune inscription</h3>
                <p class="mt-1 text-sm text-gray-500">Vous n'avez pas encore d'inscription à une formation.</p>
                <div class="mt-6">
                    <a href="{{ route('formations.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        Découvrir nos formations
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection



