@extends('layouts.app')

@section('title', __('contact.title'))

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">

        {{-- Message de confirmation --}}
        @if (session('success'))
            <div
                class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2.5 dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-200">
                <x-fas-check-circle class="size-4 text-emerald-600 shrink-0" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div
            class="bg-white border border-gray-200 rounded-2xl shadow-2xs dark:bg-neutral-800 dark:border-neutral-700 overflow-hidden">
            {{-- En-tête vert INS Cameroun --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 py-5 px-6 bg-emerald-700 text-white">
                <div class="flex items-start gap-3">
                    <x-fas-envelope class="size-6 text-emerald-200 shrink-0 mt-0.5" />
                    <div>
                        <h1 class="text-xl font-bold">{{ __('contact.title') }}</h1>
                        <p class="text-xs text-emerald-100 mt-0.5">{{ __('contact.subtitle') }}</p>
                    </div>
                </div>

                <a href="{{ route('home') }}"
                    class="py-1.5 px-3 inline-flex items-center gap-1.5 rounded-lg text-xs font-medium bg-emerald-800/80 text-white hover:bg-emerald-900 transition-colors self-start sm:self-center shrink-0">
                    <x-fas-arrow-left class="size-3" />
                    {{ __('contact.back_home') }}
                </a>
            </div>

            <div class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Colonne gauche : Informations de contact --}}
                <div class="space-y-5 lg:border-e lg:border-gray-200 lg:pe-6 dark:lg:border-neutral-700">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">
                        {{ __('contact.info.title') }}
                    </h2>

                    <div class="space-y-4 text-sm">
                        <div class="flex items-start gap-3">
                            <span
                                class="p-2 rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 shrink-0">
                                <x-fas-map-marker-alt class="size-4" />
                            </span>
                            <div>
                                <p class="text-xs font-semibold uppercase text-gray-400">
                                    {{ __('contact.info.address_label') }}</p>
                                <p class="text-gray-700 dark:text-neutral-300 mt-0.5">{{ __('contact.info.address_value') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span
                                class="p-2 rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 shrink-0">
                                <x-fas-envelope class="size-4" />
                            </span>
                            <div>
                                <p class="text-xs font-semibold uppercase text-gray-400">
                                    {{ __('contact.info.email_label') }}</p>
                                <p class="text-gray-700 dark:text-neutral-300 mt-0.5">{{ __('contact.info.email_value') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span
                                class="p-2 rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 shrink-0">
                                <x-fas-clock class="size-4" />
                            </span>
                            <div>
                                <p class="text-xs font-semibold uppercase text-gray-400">
                                    {{ __('contact.info.hours_label') }}</p>
                                <p class="text-gray-700 dark:text-neutral-300 mt-0.5">{{ __('contact.info.hours_value') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Colonne droite : Formulaire --}}
                <div class="lg:col-span-2">
                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-5" x-data="{ submitting: false }"
                        @submit="submitting = true">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Nom complet -->
                            <div>
                                <label for="contact-name"
                                    class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                                    {{ __('contact.form.name') }} <span class="text-red-600">*</span>
                                </label>
                                <input type="text" id="contact-name" name="name"
                                    value="{{ Auth::check() ? Auth::user()->name : old('name') }}" @readonly(Auth::check())
                                    required placeholder="{{ __('contact.form.name_placeholder') }}"
                                    @class([
                                        'py-2.5 px-4 block w-full border rounded-lg text-sm',
                                        'bg-gray-100 border-gray-300 text-gray-600 cursor-not-allowed dark:bg-neutral-900/60 dark:border-neutral-700 dark:text-neutral-400' => Auth::check(),
                                        'bg-white border-gray-300 text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white' => !Auth::check(),
                                    ])>
                                @error('name')
                                    <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="contact-email"
                                    class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                                    {{ __('contact.form.email') }} <span class="text-red-600">*</span>
                                </label>
                                <input type="email" id="contact-email" name="email"
                                    value="{{ Auth::check() ? Auth::user()->email : old('email') }}" @readonly(Auth::check())
                                    required placeholder="{{ __('contact.form.email_placeholder') }}"
                                    @class([
                                        'py-2.5 px-4 block w-full border rounded-lg text-sm',
                                        'bg-gray-100 border-gray-300 text-gray-600 cursor-not-allowed dark:bg-neutral-900/60 dark:border-neutral-700 dark:text-neutral-400' => Auth::check(),
                                        'bg-white border-gray-300 text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white' => !Auth::check(),
                                    ])>
                                @error('email')
                                    <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Organisation -->
                            <div>
                                <label for="contact-org"
                                    class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                                    {{ __('contact.form.organization') }}
                                </label>
                                <input type="text" id="contact-org" name="organization"
                                    value="{{ Auth::check() ? Auth::user()->partenaireName?->nom ?? __('data.create.not_defined') : old('organization') }}"
                                    @readonly(Auth::check()) placeholder="{{ __('contact.form.organization_placeholder') }}"
                                    @class([
                                        'py-2.5 px-4 block w-full border rounded-lg text-sm',
                                        'bg-gray-100 border-gray-300 text-gray-600 cursor-not-allowed dark:bg-neutral-900/60 dark:border-neutral-700 dark:text-neutral-400' => Auth::check(),
                                        'bg-white border-gray-300 text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white' => !Auth::check(),
                                    ])>
                                @error('organization')
                                    <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Sujet -->
                            <div>
                                <label for="contact-subject"
                                    class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                                    {{ __('contact.form.subject') }} <span class="text-red-600">*</span>
                                </label>
                                <select id="contact-subject" name="subject" required
                                    class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                                    <option value="">{{ __('contact.form.subject_placeholder') }}</option>
                                    @foreach (['access', 'deposit', 'technical', 'other'] as $key)
                                        <option value="{{ $key }}" @selected(old('subject') === $key)>
                                            {{ __('contact.form.subjects.' . $key) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('subject')
                                    <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="contact-message"
                                class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                                {{ __('contact.form.message') }} <span class="text-red-600">*</span>
                            </label>
                            <textarea id="contact-message" name="message" rows="5" required
                                placeholder="{{ __('contact.form.message_placeholder') }}"
                                class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bouton d'envoi -->
                        <div class="flex justify-end pt-2">
                            <button type="submit" :disabled="submitting"
                                class="py-2.5 px-6 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 disabled:opacity-50 shadow-2xs transition-colors cursor-pointer">
                                <x-fas-paper-plane class="size-4" x-show="!submitting" />
                                <span x-show="!submitting">{{ __('contact.form.submit') }}</span>
                                <span x-show="submitting" style="display: none;">{{ __('contact.form.sending') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
