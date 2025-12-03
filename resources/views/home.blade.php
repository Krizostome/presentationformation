@extends('layouts.app')

@section('title', 'CITECH - Plateforme de Formation Professionnelle')

@section('content')
<!-- Section Hero -->
<section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-24 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 text-center relative z-10 content-to-animate opacity-0 translate-y-10">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Bienvenue chez <span class="text-yellow-300">CITECH</span></h1>
        <p class="text-xl md:text-2xl mb-10 max-w-3xl mx-auto">
            Centre d'Innovation Technologique et de Formation Professionnelle. 
            Développez vos compétences avec nos formations adaptées au marché du travail.
        </p>
        <div class="space-x-4">
            <a href="{{ route('formations.index') }}" 
               class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition transform hover:-translate-y-1 hover:shadow-lg">
                Découvrir nos formations
            </a>
            <a href="{{ route('register') }}" 
               class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition transform hover:-translate-y-1 hover:shadow-lg">
                S'inscrire maintenant
            </a>
        </div>
    </div>
</section>

<!-- Présentation de la structure -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16 content-to-animate opacity-0 translate-y-10">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">À propos de CITECH</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                CITECH est un centre de formation reconnu, spécialisé dans les technologies de l'information 
                et les compétences numériques. Nous formons les professionnels de demain.
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-12">
            @foreach([
                ['color' => 'blue', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title' => 'Formation de Qualité', 'desc' => 'Des programmes conçus par des experts du secteur'],
                ['color' => 'green', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Accompagnement Personnalisé', 'desc' => 'Un suivi individuel pour garantir votre réussite'],
                ['color' => 'purple', 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m8 0H8m8 0v2a2 2 0 01-2 2H10a2 2 0 01-2-2V8m8 0V6a2 2 0 00-2-2H10a2 2 0 00-2 2v2', 'title' => 'Insertion Professionnelle', 'desc' => 'Un réseau d\'entreprises partenaires pour votre emploi']
            ] as $item)
            <div class="text-center content-to-animate opacity-0 translate-y-10">
                <div class="bg-{{ $item['color'] }}-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 hover:scale-110 transition-transform">
                    <svg class="w-10 h-10 text-{{ $item['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-semibold mb-2">{{ $item['title'] }}</h3>
                <p class="text-gray-600">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Catalogue de formations -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16 content-to-animate opacity-0 translate-y-10">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Nos Formations Populaires</h2>
            <p class="text-lg text-gray-600">Découvrez nos formations les plus demandées</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($formations as $formation)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:-translate-y-2 hover:shadow-2xl transition-all duration-300 content-to-animate opacity-0 translate-y-10">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $formation->nom }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($formation->description, 100) }}</p>
                    
                    <div class="space-y-2 mb-4">
                        <p class="text-sm text-gray-500">
                            <span class="font-medium">Durée:</span> {{ $formation->duree_mois }} mois
                        </p>
                        <p class="text-sm text-gray-500">
                            <span class="font-medium">Modules:</span> {{ $formation->modules->count() }}
                        </p>
                        <p class="text-lg font-bold text-blue-600">{{ number_format($formation->prix, 0, ',', ' ') }} FCFA</p>
                    </div>

                    <div class="flex space-x-3">
                        <a href="{{ route('formations.show', $formation) }}" 
                           class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition transform hover:scale-105">
                            Voir détails
                        </a>
                        <a href="{{ route('inscriptions.create', $formation) }}" 
                           class="flex-1 bg-green-600 text-white text-center py-2 px-4 rounded-lg hover:bg-green-700 transition transform hover:scale-105">
                            S'inscrire
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Avis des étudiants (Carousel) -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16 content-to-animate opacity-0 translate-y-10">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Ce que disent nos étudiants</h2>
            <p class="text-lg text-gray-600">Témoignages de nos anciens apprenants</p>
        </div>
        
        <div class="content-to-animate opacity-0 translate-y-10">
            <div class="swiper">
                <div class="swiper-wrapper">
                    @foreach($avis as $avis_item)
                    <div class="swiper-slide">
                        <div class="bg-gray-50 rounded-xl p-6 shadow hover:shadow-lg transform transition-all duration-300">
                            <div class="flex mb-4">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= $avis_item->note ? 'text-yellow-400' : 'text-gray-300' }}" 
                                         fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-gray-600 mb-4 italic">"{{ $avis_item->commentaire }}"</p>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $avis_item->nom }}</p>
                                <p class="text-sm text-gray-500">{{ $avis_item->formation }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <!-- Pagination -->
                <div class="swiper-pagination mt-6"></div>
                <!-- Navigation -->
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
    </div>
</section>

<!-- Swiper CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Animation au scroll
    const elements = document.querySelectorAll('.content-to-animate');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.classList.remove('opacity-0', 'translate-y-10');
                entry.target.classList.add('opacity-100', 'translate-y-0', 'transition', 'duration-700', 'ease-out');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    elements.forEach(el => observer.observe(el));

    // Swiper Carousel
    const swiper = new Swiper('.swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        autoplay: {
            delay: 5000,
        },
        breakpoints: {
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
    });
});
</script>


<!-- Call to Action -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-indigo-700 text-white relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 text-center content-to-animate opacity-0 translate-y-10">
        <h2 class="text-4xl font-bold mb-4">Prêt à commencer votre formation ?</h2>
        <p class="text-xl mb-8">Rejoignez des centaines d'étudiants qui ont transformé leur carrière avec CITECH</p>
        <a href="{{ route('formations.index') }}" 
           class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition transform hover:scale-105">
            Choisir ma formation
        </a>
    </div>
</section>

<!-- Intersection Observer pour animation scroll -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const elements = document.querySelectorAll('.content-to-animate');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.classList.remove('opacity-0', 'translate-y-10');
                entry.target.classList.add('opacity-100', 'translate-y-0', 'transition', 'duration-700', 'ease-out');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    elements.forEach(el => observer.observe(el));
});


</script>
@endsection
