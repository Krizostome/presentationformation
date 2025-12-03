@extends('layouts.app')

@section('title', $formation->nom . ' - CITECH')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $formation->nom }}</h1>
            <p class="text-xl mb-6 max-w-3xl mx-auto">{{ $formation->description }}</p>
            <div class="flex flex-wrap justify-center gap-4 text-lg">
                <span class="bg-white/20 px-4 py-2 rounded-full">
                    <i class="fas fa-clock mr-2"></i>{{ $formation->duree_mois }} mois
                </span>
                <span class="bg-white/20 px-4 py-2 rounded-full">
                    <i class="fas fa-tag mr-2"></i>{{ number_format($formation->prix, 0, ',', ' ') }} FCFA
                </span>
            </div>
        </div>
    </div>
</section>

<!-- Contenu Principal -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Contenu principal -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Objectifs -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-bullseye text-blue-600 mr-3"></i>
                        Objectifs de la formation
                    </h2>
                    <p class="text-gray-700 leading-relaxed">{{ $formation->objectifs }}</p>
                </div>

                <!-- Modules -->
                @if($formation->modules->count() > 0)
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-list text-blue-600 mr-3"></i>
                        Modules de formation
                    </h2>
                    <div class="space-y-4">
                        @foreach($formation->modules as $module)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <h3 class="font-semibold text-gray-900 mb-2">{{ $module->nom }}</h3>
                            <p class="text-gray-600 text-sm mb-2">{{ $module->description }}</p>
                            <span class="inline-flex items-center text-sm text-blue-600">
                                <i class="fas fa-clock mr-1"></i>
                                {{ $module->duree_heures }} heures
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Débouchés -->
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-briefcase text-blue-600 mr-3"></i>
                        Débouchés professionnels
                    </h2>
                    <p class="text-gray-700 leading-relaxed">{{ $formation->debouches }}</p>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Carte d'inscription -->
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-6">
                    <div class="text-center mb-6">
                        <div class="text-3xl font-bold text-blue-600 mb-2">
                            {{ number_format($formation->prix, 0, ',', ' ') }} FCFA
                        </div>
                        <p class="text-gray-600">Formation complète</p>
                    </div>

                    <div class="space-y-4 mb-6">
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-calendar-alt text-blue-600 mr-3 w-5"></i>
                            <span>Durée: {{ $formation->duree_mois }} mois</span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-users text-blue-600 mr-3 w-5"></i>
                            <span>Places limitées</span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-certificate text-blue-600 mr-3 w-5"></i>
                            <span>Certificat inclus</span>
                        </div>
                    </div>

                    @auth
                        <a href="{{ route('inscriptions.create', $formation) }}" 
                           class="w-full bg-blue-600 text-white text-center py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transition transform hover:scale-105 block">
                            S'inscrire maintenant
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="w-full bg-blue-600 text-white text-center py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transition transform hover:scale-105 block">
                            Se connecter pour s'inscrire
                        </a>
                    @endauth

                    <div class="mt-4 text-center">
                        <a href="{{ route('formations.index') }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm">
                            ← Voir toutes les formations
                        </a>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
</section>

<!-- Section CTA -->
<section class="bg-gradient-to-r from-green-600 to-blue-600 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Prêt à commencer votre formation ?</h2>
        <p class="text-xl mb-8">Rejoignez des centaines d'étudiants qui ont déjà transformé leur carrière avec CITECH.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @auth
                <a href="{{ route('inscriptions.create', $formation) }}" 
                   class="bg-white text-blue-600 font-semibold py-3 px-8 rounded-lg hover:bg-gray-100 transition transform hover:-translate-y-1">
                    S'inscrire maintenant
                </a>
            @else
                <a href="{{ route('login') }}" 
                   class="bg-white text-blue-600 font-semibold py-3 px-8 rounded-lg hover:bg-gray-100 transition transform hover:-translate-y-1">
                    Se connecter pour s'inscrire
                </a>
            @endauth
            <a href="#" 
               class="border-2 border-white text-white font-semibold py-3 px-8 rounded-lg hover:bg-white hover:text-blue-600 transition">
                Nous contacter
            </a>
        </div>
    </div>
</section>
@endsection


