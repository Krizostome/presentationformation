<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
               @yield('content')
            </main>
        </div>

        <!-- Footer -->
<footer class="bg-gray-900 text-white py-12 mt-20">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-3 gap-8">
        <!-- Logo et description -->
        <div class="space-y-4">
            <h3 class="text-2xl font-bold text-yellow-400">CITECH</h3>
            <p class="text-gray-300">
                Centre d'Innovation Technologique et de Formation Professionnelle.
                Développez vos compétences avec nos formations de qualité.
            </p>
            <div class="flex space-x-4">
                <a href="#" class="text-gray-300 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-gray-300 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-gray-300 hover:text-white transition"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="text-gray-300 hover:text-white transition"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

        <!-- Liens rapides -->
        <div class="space-y-2">
            <h4 class="text-xl font-semibold mb-4">Liens rapides</h4>
            <ul class="space-y-2">
                <li><a href="" class="hover:text-yellow-400 transition">Nos Formations</a></li>
                <li><a href="" class="hover:text-yellow-400 transition">S'inscrire</a></li>
                <li><a href="" class="hover:text-yellow-400 transition">Contact</a></li>
                <li><a href="" class="hover:text-yellow-400 transition">À propos</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="space-y-2">
            <h4 class="text-xl font-semibold mb-4">Contact</h4>
            <p class="text-gray-300">Adresse : 123 Rue de la Technologie, Cotonou, Bénin</p>
            <p class="text-gray-300">Email : <a href="mailto:contact@citech.bj" class="hover:text-yellow-400 transition">contact@citech.bj</a></p>
            <p class="text-gray-300">Téléphone : +229 123 456 78</p>
        </div>
    </div>

    <div class="border-t border-gray-800 mt-8 pt-6 text-center text-gray-400 text-sm">
        &copy; {{ date('Y') }} CITECH. Tous droits réservés.
    </div>
</footer>

<!-- FontAwesome pour les icônes sociales -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    </body>
</html>

