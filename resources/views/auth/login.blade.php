<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-600 via-indigo-700 to-purple-700">
        <div class="w-full max-w-md bg-white shadow-2xl rounded-2xl p-8">
            
            <!-- Logo ou titre -->
            <div class="text-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Bienvenue 👋</h1>
                <p class="text-gray-600">Connectez-vous pour continuer</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" 
                        type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <x-input-label for="password" :value="__('Mot de passe')" />
                    <x-text-input id="password" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm"
                        type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                        <span class="ml-2 text-sm text-gray-600">{{ __('Se souvenir de moi') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-indigo-600 hover:underline" href="{{ route('password.request') }}">
                            {{ __('Mot de passe oublié ?') }}
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <div>
                    <x-primary-button class="w-full justify-center bg-indigo-600 hover:bg-indigo-700 text-white text-lg py-2 rounded-lg transition duration-200 shadow-md">
                        {{ __('Se connecter') }}
                    </x-primary-button>
                </div>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center">
                <hr class="flex-1 border-gray-300">
                <span class="px-4 text-gray-400 text-sm">OU</span>
                <hr class="flex-1 border-gray-300">
            </div>

            <!-- Create Account -->
            <div class="text-center">
                <p class="text-gray-600 text-sm">Pas encore de compte ? 
                    <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Inscrivez-vous</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
