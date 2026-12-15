@extends('layouts.app')

@section('title', __('Nouveau Dépôt de Données'))

@section('content')
    <div class="max-w-4xl mx-auto">

        <!-- Carte principale (Ancienne modale convertie en simple div) -->
        <div
            class="bg-white border border-gray-200 rounded-2xl shadow-2xs dark:bg-neutral-800 dark:border-neutral-700 overflow-hidden">

            <!-- En-tête vert INS Cameroun -->
            <div class="flex justify-between items-center py-4 px-6 bg-emerald-700 text-white">
                <div class="flex items-center gap-2.5">
                    <x-fas-cloud-upload-alt class="size-5 text-emerald-200" />
                    <div>
                        <h1 class="text-lg font-bold">{{ __('Nouveau Dépôt de Données') }}</h1>
                        <p class="text-xs text-emerald-100">
                            {{ __('Ingestion et partage de fichiers statistiques (CSV, Excel, JSON)') }}</p>
                    </div>
                </div>

                <a href="{{ route('data.index') }}"
                    class="py-1.5 px-3 inline-flex items-center gap-1.5 rounded-lg text-xs font-medium bg-emerald-800/80 text-white hover:bg-emerald-900 transition-colors">
                    <x-fas-arrow-left class="size-3" />
                    {{ __('Liste des dépôts') }}
                </a>
            </div>

            <!-- Formulaire standard POST avec upload de fichier -->
            <form method="POST" action="{{ route('data.store') }}" enctype="multipart/form-data">
                @csrf



                <div class="p-6 space-y-5">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <!-- Structure émettrice -->
                        <div>
                            <label for="data-sender_partenaire_id"
                                class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                                {{ __('Structure émettrice') }}
                            </label>
                            <input type="text" id="data-sender_partenaire_id"
                                value="{{ Auth::user()->partenaireName->nom ?? __('Non définie') }}" disabled
                                class="py-2.5 px-4 block w-full rounded-lg text-sm bg-gray-100 border border-gray-300 text-gray-600 cursor-not-allowed dark:bg-neutral-900/60 dark:border-neutral-700 dark:text-neutral-400">
                                <input type="hidden" name="partenaire_id" value="{{ Auth::user()->partenaireName->id}}">
                        </div>

                        <!-- Déposant -->
                        <div>
                            <label for="data-user_id"
                                class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                                {{ __('Déposé par') }}
                            </label>
                            <input type="text" id="data-user_id"
                                value="{{ Auth::user()->name }} ({{ Auth::user()->email }})" disabled
                                class="py-2.5 px-4 block w-full rounded-lg text-sm bg-gray-100 border border-gray-300 text-gray-600 cursor-not-allowed dark:bg-neutral-900/60 dark:border-neutral-700 dark:text-neutral-400">
                            <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                        </div>

                    </div>

                    <!-- Ligne 1 : Référence & Période -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="data-reference"
                                class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                                {{ __('Référence') }} <span
                                    class="text-xs font-normal text-gray-400">({{ __('Auto-générée si vide') }})</span>
                            </label>
                            <input type="text" id="data-reference" name="reference" value="{{ old('reference') }}"
                                placeholder="{{ __('ex: DEP-2026-001') }}" @class([
                                    'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                    'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has(
                                        'reference'),
                                    'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has(
                                        'reference'),
                                ])>
                            @error('reference')
                                <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="data-periode"
                                class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                                {{ __('Période statistique') }}
                            </label>
                            <input type="text" id="data-periode" name="periode" value="{{ old('periode') }}"
                                placeholder="{{ __('ex: 2026-Q4, Nov 2026, Année 2026...') }}"
                                @class([
                                    'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                    'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has(
                                        'periode'),
                                    'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has(
                                        'periode'),
                                ])>
                            @error('periode')
                                <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Ligne 2 : Titre -->
                    <div>
                        <label for="data-titre" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Titre du jeu de données') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="text" id="data-titre" name="titre" value="{{ old('titre') }}" required
                            placeholder="{{ __('ex: Indice des Prix à la Consommation - Décembre 2026') }}"
                            @class([
                                'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has(
                                    'titre'),
                                'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has(
                                    'titre'),
                            ])>
                        @error('titre')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>



                    <div x-data="{ files: [] }">
                        <label for="data-fichiers" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Fichiers de données (CSV, XLSX, JSON)') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="file" id="data-fichiers" name="fichiers[]" multiple
                            accept=".csv,.txt,.xlsx,.xls,.json" required @change="files = Array.from($event.target.files)"
                            @class([
                                'block w-full text-sm text-gray-700 bg-white rounded-lg cursor-pointer file:me-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:bg-neutral-900 dark:text-neutral-300',
                                'border border-gray-300 focus:border-emerald-600 dark:border-neutral-600' =>
                                    !$errors->has('fichiers') && !$errors->has('fichiers.*'),
                                'border-2 border-red-500' =>
                                    $errors->has('fichiers') || $errors->has('fichiers.*'),
                            ])>

                        <p class="text-xs text-gray-500 mt-1.5">
                            {{ __('Formats acceptés : CSV, Excel (.xlsx, .xls), JSON — Vous pouvez sélectionner plusieurs fichiers (Max : 20 Mo par fichier).') }}
                        </p>

                        <!-- Liste des fichiers sélectionnés -->
                        <template x-if="files.length > 0">
                            <ul
                                class="mt-2.5 space-y-1 text-xs text-gray-700 dark:text-neutral-300 bg-gray-50 dark:bg-neutral-900/60 p-3 rounded-lg border border-gray-200 dark:border-neutral-700">
                                <template x-for="(file, index) in files" :key="index">
                                    <li class="flex items-center justify-between">
                                        <span class="truncate font-medium" x-text="file.name"></span>
                                        <span class="text-gray-400 ms-2 shrink-0"
                                            x-text="(file.size / 1024).toFixed(1) + ' Ko'"></span>
                                    </li>
                                </template>
                            </ul>
                        </template>

                        @error('fichiers')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                        @error('fichiers.*')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Ligne 5 : Description -->
                    <div>
                        <label for="data-description"
                            class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Description & Notes méthodologiques') }}
                        </label>
                        <textarea id="data-description" name="description" rows="4"
                            placeholder="{{ __('Décrivez le contenu du fichier, les variables clés, la source...') }}"
                            @class([
                                'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has(
                                    'description'),
                                'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has(
                                    'description'),
                            ])>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>


                </div>

                <!-- Pied du formulaire (Boutons) -->
                <div
                    class="flex justify-end items-center gap-x-3 py-4 px-6 border-t border-gray-200 bg-gray-50 dark:bg-neutral-800/80 dark:border-neutral-700">
                    <a href="{{ route('data.index') }}"
                        class="py-2.5 px-4 inline-flex items-center text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 transition-colors dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-300">
                        {{ __('Annuler') }}
                    </a>

                    <button type="submit"
                        class="py-2.5 px-5 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 shadow-2xs transition-colors cursor-pointer">
                        <x-fas-save class="size-4" />
                        {{ __('Enregistrer le dépôt') }}
                    </button>
                </div>
            </form>

        </div>
    </div>
@endsection
