<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-600 via-indigo-700 to-blue-800">
        <div class="w-full max-w-md bg-white shadow-2xl rounded-2xl p-8">

            <!-- Titre -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">🔑 Mot de passe oublié ?</h1>
                <p class="text-gray-600 text-sm mt-2">
                    Pas de souci ! Entrez votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Formulaire -->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <x-input-label for="email" :value="__('Adresse Email')" />
                    <x-text-input id="email" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm"
                        type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
                </div>

                <!-- Bouton -->
                <div class="mt-6">
                    <x-primary-button class="w-full justify-center bg-indigo-600 hover:bg-indigo-700 text-white text-lg py-2 rounded-lg transition duration-200 shadow-md">
                        {{ __('Envoyer le lien de réinitialisation') }}
                    </x-primary-button>
                </div>
            </form>

            <!-- Retour connexion -->
            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm text-indigo-600 hover:underline">
                    ⬅ Retour à la connexion
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
