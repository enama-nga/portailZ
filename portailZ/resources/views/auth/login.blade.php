<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Login') }} - {{ config('app.name', 'INS Cameroun') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 dark:bg-neutral-900 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white border border-gray-200 rounded-2xl shadow-lg overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
        <!-- Green Header Banner -->
        <div class="bg-emerald-700 py-6 px-6 text-center text-white">
            <a href="{{ route('home') }}" class="inline-block mb-2">
                <img class="h-12 w-auto mx-auto" src="{{ asset('images/logo.png') }}" alt="INS Cameroun">
            </a>
            <h1 class="text-xl font-bold">{{ __('Connexion au Portail') }}</h1>
            <p class="text-xs text-emerald-100 mt-1">{{ __('Partage de données - INS Cameroun') }}</p>
        </div>

        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                        {{ __('Adresse Email') }} <span class="text-red-600">*</span>
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="exemple@ins-cameroun.cm"
                           class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-200">
                    @error('email')
                        <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                        {{ __('Mot de passe') }} <span class="text-red-600">*</span>
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="••••••••"
                           class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-200">
                    @error('password')
                        <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label for="remember" class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input id="remember"
                               name="remember"
                               type="checkbox"
                               class="size-4 rounded-sm border-gray-300 text-emerald-600 focus:ring-emerald-600">
                        <span class="text-sm text-gray-600 dark:text-neutral-400">{{ __('Se souvenir de moi') }}</span>
                    </label>
                </div>

                <!-- Submit -->
                <button type="submit"
                        class="w-full py-2.5 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 focus:outline-hidden shadow-2xs transition-colors cursor-pointer">
                    {{ __('Se connecter') }}
                </button>
            </form>
        </div>
    </div>

</body>
</html>
