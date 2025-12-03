@extends('layouts.app')

@section('title', 'Nos Formations - CITECH')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-24 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-6 animate-fade-in">Nos Formations Professionnelles</h1>
        <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto animate-fade-in delay-200">
            Découvrez nos différents modules et développez vos compétences pour réussir dans le marché du travail.
        </p>
        <a href="#formations" 
           class="inline-block bg-white text-blue-600 font-semibold py-3 px-8 rounded-lg hover:bg-gray-100 transition transform hover:-translate-y-1 animate-fade-in delay-400">
            Explorer les formations
        </a>
    </div>
</section>

<!-- Section Formations -->
<section id="formations" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Nos Formations</h2>
            <p class="text-lg text-gray-600">Choisissez parmi nos modules de formation professionnelle adaptés à vos besoins</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($formations as $formation)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:-translate-y-2 hover:shadow-2xl transition-all duration-300">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $formation->nom }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($formation->description, 120) }}</p>
                    
                    <div class="space-y-2 mb-4">
                        <p class="text-sm text-gray-500">
                            <span class="font-medium">Durée:</span> {{ $formation->duree_mois }} mois
                        </p>
                        <p class="text-sm text-gray-500">
                            <span class="font-medium">Modules:</span> {{ $formation->modules->count() }}
                        </p>
                        <p class="text-lg font-bold text-blue-600">{{ number_format($formation->prix, 0, ',', ' ') }} FCFA</p>
                    </div>

                    <div class="flex space-x-2">
                        <a href="{{ route('formations.show', $formation) }}" 
                           class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded hover:bg-blue-700 transition transform hover:scale-105">
                            Voir détails
                        </a>
                        <a href="{{ route('inscriptions.create', $formation) }}" 
                           class="flex-1 bg-green-600 text-white text-center py-2 px-4 rounded hover:bg-green-700 transition transform hover:scale-105">
                            S'inscrire
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Animation CSS -->
<style>
@keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fadeInUp 0.8s ease forwards;
}
.animate-fade-in.delay-200 { animation-delay: 0.2s; }
.animate-fade-in.delay-400 { animation-delay: 0.4s; }
</style>

@endsection



