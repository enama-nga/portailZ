@extends('layouts.app')

@section('title', __('profile.title'))

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Message de confirmation --}}
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2.5 dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-200">
                <x-fas-check-circle class="size-4 text-emerald-600 shrink-0" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- En-tête --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-2xs overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 py-5 px-6 bg-emerald-700 text-white">
                <div class="flex items-start gap-3">
                    <x-fas-user-cog class="size-6 text-emerald-200 shrink-0 mt-0.5" />
                    <div>
                        <h1 class="text-xl font-bold">{{ __('profile.title') }}</h1>
                        <p class="text-xs text-emerald-100 mt-0.5">{{ __('profile.subtitle') }}</p>
                    </div>
                </div>

                <a href="{{ route('home') }}"
                    class="py-1.5 px-3 inline-flex items-center gap-1.5 rounded-lg text-xs font-medium bg-emerald-800/80 text-white hover:bg-emerald-900 transition-colors self-start sm:self-center shrink-0">
                    <x-fas-arrow-left class="size-3" />
                    {{ __('profile.back_home') }}
                </a>
            </div>

            {{-- Formulaire 1 : Informations du profil & Langue --}}
            <form method="POST" action="{{ route('profile.update') }}" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-neutral-700 pb-2">
                    {{ __('profile.info.title') }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Nom -->
                    <div>
                        <label for="pref-name" class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('profile.info.name') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="text" id="pref-name" name="name" value="{{ old('name', $user->name) }}" required
                            class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                        @error('name')
                            <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="pref-email" class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('profile.info.email') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="email" id="pref-email" name="email" value="{{ old('email', $user->email) }}" required
                            class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                        @error('email')
                            <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Structure partenaire (lecture seule) -->
                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('profile.info.partner') }}
                        </label>
                        <input type="text" value="{{ $user->partenaireName?->nom ?? __('data.create.not_defined') }}" disabled
                            class="py-2.5 px-4 block w-full rounded-lg text-sm bg-gray-100 border border-gray-300 text-gray-600 cursor-not-allowed dark:bg-neutral-900/60 dark:border-neutral-700 dark:text-neutral-400">
                    </div>

                    <!-- Rôle (lecture seule) -->
                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('profile.info.role') }}
                        </label>
                        <input type="text" value="{{ $user->roleName?->nom ?? __('nav.user') }}" disabled
                            class="py-2.5 px-4 block w-full rounded-lg text-sm bg-gray-100 border border-gray-300 text-gray-600 cursor-not-allowed dark:bg-neutral-900/60 dark:border-neutral-700 dark:text-neutral-400">
                    </div>
                </div>

                <!-- Langue par défaut -->
                <div class="max-w-sm">
                    <label for="pref-lang" class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                        {{ __('profile.info.language') }}
                    </label>
                    <select id="pref-lang" name="lang"
                        class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                        <option value="{{ \App\Models\User::LANG_FR }}" @selected((int) old('lang', $user->lang) === \App\Models\User::LANG_FR)>
                            {{ __('profile.info.lang_fr') }}
                        </option>
                        <option value="{{ \App\Models\User::LANG_EN }}" @selected((int) old('lang', $user->lang) === \App\Models\User::LANG_EN)>
                            {{ __('profile.info.lang_en') }}
                        </option>
                    </select>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                        class="py-2.5 px-5 inline-flex items-center gap-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 shadow-2xs transition-colors cursor-pointer">
                        <x-fas-save class="size-4" />
                        {{ __('profile.info.save_btn') }}
                    </button>
                </div>
            </form>
        </div>

        {{-- Formulaire 2 : Changement de mot de passe --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-2xs p-6 dark:bg-neutral-800 dark:border-neutral-700">
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-neutral-700 pb-2">
                    {{ __('profile.password.title') }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label for="current-password" class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('profile.password.current') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="password" id="current-password" name="current_password" required
                            class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                        @error('current_password')
                            <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new-password" class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('profile.password.new') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="password" id="new-password" name="password" required
                            class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                        @error('password')
                            <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="confirm-password" class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('profile.password.confirm') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="password" id="confirm-password" name="password_confirmation" required
                            class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                        class="py-2.5 px-5 inline-flex items-center gap-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 shadow-2xs transition-colors cursor-pointer">
                        <x-fas-key class="size-4" />
                        {{ __('profile.password.save_btn') }}
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection