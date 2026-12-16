@extends('layouts.app')

@section('title', __('privacy.title'))

@section('content')
    <div class="max-w-4xl mx-auto">
        <div
            class="bg-white border border-gray-200 rounded-2xl shadow-2xs dark:bg-neutral-800 dark:border-neutral-700 overflow-hidden">

            <!-- En-tête vert INS Cameroun -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 py-5 px-6 bg-emerald-700 text-white">
                <div class="flex items-start gap-3">
                    <x-fas-shield-alt class="size-6 text-emerald-200 shrink-0 mt-0.5" />
                    <div>
                        <h1 class="text-xl font-bold">{{ __('privacy.title') }}</h1>
                        <p class="text-xs text-emerald-100 mt-0.5">{{ __('privacy.subtitle') }}</p>
                    </div>
                </div>

                <a href="{{ route('home') }}"
                    class="py-1.5 px-3 inline-flex items-center gap-1.5 rounded-lg text-xs font-medium bg-emerald-800/80 text-white hover:bg-emerald-900 transition-colors self-start sm:self-center shrink-0">
                    <x-fas-arrow-left class="size-3" />
                    {{ __('privacy.back_home') }}
                </a>
            </div>

            <!-- Contenu -->
            <div class="p-6 sm:p-8 space-y-6 text-sm text-gray-700 dark:text-neutral-300 leading-relaxed">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-neutral-700">
                    <span
                        class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                        {{ __('privacy.last_updated') }}
                    </span>
                </div>

                <!-- Section 1 -->
                <section class="space-y-2">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">
                        {{ __('privacy.sections.purpose.title') }}
                    </h2>
                    <p>{{ __('privacy.sections.purpose.content') }}</p>
                </section>

                <!-- Section 2 -->
                <section class="space-y-2">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">
                        {{ __('privacy.sections.data_collected.title') }}
                    </h2>
                    <ul class="list-disc ps-5 space-y-1.5">
                        @foreach (__('privacy.sections.data_collected.items') as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </section>

                <!-- Section 3 -->
                <section class="space-y-2">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">
                        {{ __('privacy.sections.confidentiality.title') }}
                    </h2>
                    <p>{{ __('privacy.sections.confidentiality.content') }}</p>
                </section>

                <!-- Section 4 -->
                <section class="space-y-2">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">
                        {{ __('privacy.sections.security.title') }}
                    </h2>
                    <p>{{ __('privacy.sections.security.content') }}</p>
                </section>

                <!-- Section 5 -->
                <section class="space-y-2">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">
                        {{ __('privacy.sections.rights.title') }}
                    </h2>
                    <p>{{ __('privacy.sections.rights.content') }}</p>
                </section>
            </div>
        </div>
    </div>
@endsection
