@php
    $isRejected = $data->statut === \App\Enums\DataStatus::REJETE;
    $isValidated = in_array($data->statut, [\App\Enums\DataStatus::VALIDE, \App\Enums\DataStatus::PUBLIE]);
@endphp
@extends('layouts.app')

@section('title', $data->titre . ' - ' . __('Détails du dépôt'))

@section('content')
    <div x-data="{
        editing: {{ $errors->hasAny(['reference', 'titre', 'partenaire_id', 'fichier']) ? 'true' : 'false' }},
        statusModal: {{ $errors->has('motif_rejet') ? 'true' : 'false' }},
        targetStatus: '{{ old('statut', '') }}'
    }" @keydown.escape.window="statusModal = false" class="max-w-5xl mx-auto space-y-6">

        <!-- Barre supérieure : Retour + Actions principales -->
        <div class="space-y-4">
            <!-- Div 2 : Barre des boutons d'action -->
            <div
                class="flex flex-wrap items-center justify-between gap-3 bg-white border border-gray-200 rounded-2xl px-5 py-3.5 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700">
                <!-- Groupe gauche : Workflow de validation / publication -->
                <div class="flex flex-wrap items-center gap-2.5">
                    @if (Auth::user()->hasRole(['admin', 'manager']))
                        @if ($data->statut === \App\Enums\DataStatus::EN_ATTENTE)
                            <button type="button"
                                @click="targetStatus = '{{ \App\Enums\DataStatus::VALIDE->value }}'; statusModal = true"
                                class="py-2 px-4 inline-flex items-center gap-2 text-sm font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 shadow-2xs transition-colors cursor-pointer">
                                <x-fas-check class="size-3.5" />
                                {{ __('Valider') }}
                            </button>

                            <button type="button"
                                @click="targetStatus = '{{ \App\Enums\DataStatus::REJETE->value }}'; statusModal = true"
                                class="py-2 px-4 inline-flex items-center gap-2 text-sm font-semibold rounded-lg bg-rose-600 text-white hover:bg-rose-700 shadow-2xs transition-colors cursor-pointer">
                                <x-fas-times class="size-3.5" />
                                {{ __('Rejeter') }}
                            </button>
                        @endif

                        @if ($data->statut === \App\Enums\DataStatus::VALIDE)
                            <button type="button"
                                @click="targetStatus = '{{ \App\Enums\DataStatus::PUBLIE->value }}'; statusModal = true"
                                class="py-2 px-4 inline-flex items-center gap-2 text-sm font-semibold rounded-lg bg-sky-600 text-white hover:bg-sky-700 shadow-2xs transition-colors cursor-pointer">
                                <x-fas-globe class="size-3.5" />
                                {{ __('Publier') }}
                            </button>
                        @endif
                    @endif
                </div>

                <!-- Groupe droit : Fichier, Édition et Suppression -->
                <div class="flex flex-wrap items-center gap-2.5 ms-auto">
                    <a href="{{ route('data.download', $data) }}"
                        class="py-2 px-4 inline-flex items-center gap-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 shadow-2xs transition-colors">
                        <x-fas-download class="size-3.5" />
                        {{ __('Télécharger') }}
                    </a>

                    @if ($data->statut !== \App\Enums\DataStatus::PUBLIE)
                        <button type="button" @click="editing = !editing"
                            class="py-2 px-4 inline-flex items-center gap-2 text-sm font-semibold rounded-lg bg-amber-500 text-white hover:bg-amber-600 shadow-2xs transition-colors cursor-pointer">
                            <x-fas-edit class="size-3.5" />
                            <span x-text="editing ? '{{ __('Annuler édition') }}' : '{{ __('Modifier') }}'"></span>
                        </button>

                        <form method="POST" action="{{ route('data.destroy', $data) }}"
                            onsubmit="return confirm('{{ __('Êtes-vous sûr de vouloir supprimer ce dépôt ?') }}');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="py-2 px-4 inline-flex items-center gap-2 text-sm font-semibold rounded-lg bg-red-600 text-white hover:bg-red-700 shadow-2xs transition-colors cursor-pointer">
                                <x-fas-trash class="size-3.5" />
                                {{ __('Supprimer') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            <!-- Div 1 : En-tête (Retour, Référence, Statut et Titre) -->
            <div
                class="flex items-start sm:items-center gap-3.5 bg-white border border-gray-200 rounded-2xl p-5 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700">
                <a href="{{ route('data.index') }}"
                    class="p-2.5 shrink-0 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-700 transition-colors"
                    title="{{ __('Retour à la liste') }}">
                    <x-fas-arrow-left class="size-4" />
                </a>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span
                            class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-md bg-gray-100 text-gray-700 dark:bg-neutral-700 dark:text-neutral-300">
                            {{ $data->reference }}
                        </span>
                        @if ($data->statut)
                            <span
                                class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $data->statut->badgeColor() }}">
                                {{ $data->statut->label() }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white mt-1.5 break-words">
                        {{ $data->titre }}
                    </h1>
                </div>
            </div>


        </div>


        <!-- MODE CONSULTATION (Affichage de tous les champs) -->
        <div x-show="!editing" class="space-y-6">
            <div
                class="bg-white border border-gray-200 rounded-2xl shadow-2xs overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
                <div class="px-6 py-4 bg-emerald-700 text-white font-bold text-sm">
                    {{ __('Informations générales & Métadonnées du fichier') }}
                </div>

                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-sm">
                    <div>
                        <span
                            class="block text-xs font-semibold uppercase text-gray-400">{{ __('Partenaire émetteur') }}</span>
                        <p class="mt-1 font-medium text-gray-900 dark:text-white">{{ $data->partenaireName?->nom ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <span
                            class="block text-xs font-semibold uppercase text-gray-400">{{ __('Période statistique') }}</span>
                        <p class="mt-1 font-medium text-gray-900 dark:text-white">{{ $data->periode ?: '—' }}</p>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase text-gray-400">{{ __('Nom du fichier') }}</span>
                        <p class="mt-1 font-medium text-emerald-700 dark:text-emerald-400 break-all">
                            {{ $data->fichier_nom }}</p>
                    </div>

                    <div>
                        <span
                            class="block text-xs font-semibold uppercase text-gray-400">{{ __('Format & Taille') }}</span>
                        <p class="mt-1 font-medium text-gray-900 dark:text-white">
                            {{ strtoupper($data->extension) }} — {{ number_format($data->fichier_taille / 1024, 2) }} Ko
                        </p>
                    </div>

                    <div>
                        <span
                            class="block text-xs font-semibold uppercase text-gray-400">{{ __('Nombre de lignes') }}</span>
                        <p class="mt-1 font-medium text-gray-900 dark:text-white">{{ $data->nombre_lignes ?? '—' }}</p>
                    </div>

                    <div>
                        <span
                            class="block text-xs font-semibold uppercase text-gray-400">{{ __('Déposé par / Date') }}</span>
                        <p class="mt-1 font-medium text-gray-900 dark:text-white">
                            {{ $data->userName?->name ?? '—' }} <span
                                class="text-xs text-gray-400">({{ $data->created_at?->format('d/m/Y H:i') }})</span>
                        </p>
                    </div>

                    @if ($data->validated_by)
                        <div>
                            <span class="block text-xs font-semibold uppercase text-gray-400">{{ __('Traité par') }}</span>
                            <p class="mt-1 font-medium text-gray-900 dark:text-white">
                                {{ $data->validatedBy?->name }} <span
                                    class="text-xs text-gray-400">({{ $data->validated_at?->format('d/m/Y H:i') }})</span>
                            </p>
                        </div>
                    @endif

                    <div class="sm:col-span-2 lg:col-span-3">
                        <span class="block text-xs font-semibold uppercase text-gray-400">{{ __('Description') }}</span>
                        <p class="mt-1 text-gray-700 dark:text-neutral-300 whitespace-pre-line">
                            {{ $data->description ?: __('Aucune description fournie.') }}</p>
                    </div>

                    @if ($data->motif_rejet)
                        <div
                            class="sm:col-span-2 lg:col-span-3 p-4 rounded-xl bg-red-50 border border-red-200 dark:bg-red-950/30 dark:border-red-800">
                            <span
                                class="block text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Motif de rejet / Observation') }}</span>
                            <p class="mt-1 text-sm text-red-800 dark:text-red-300">{{ $data->motif_rejet }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Aperçu des premières lignes du fichier CSV/TXT -->
            @if (!empty($previewRows))
                <div
                    class="bg-white border border-gray-200 rounded-2xl shadow-2xs overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
                    <div
                        class="px-6 py-3.5 border-b border-gray-200 dark:border-neutral-700 flex items-center justify-between">
                        <h2 class="text-sm font-bold text-gray-800 dark:text-white">
                            {{ __('Aperçu du contenu du fichier (10 premières lignes)') }}</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700 text-xs">
                            <tbody class="divide-y divide-gray-100 dark:divide-neutral-800">
                                @foreach ($previewRows as $rowIndex => $cols)
                                    <tr
                                        class="{{ $rowIndex === 0 ? 'bg-emerald-50/70 font-bold text-emerald-900 dark:bg-neutral-700 dark:text-white' : 'text-gray-700 dark:text-neutral-300' }}">
                                        @foreach ($cols as $cell)
                                            <td class="px-4 py-2.5 whitespace-nowrap">{{ $cell }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <!-- MODE ÉDITION (Formulaire complet de modification et validation) -->
        <div x-show="editing" style="display: none;"
            class="bg-white border border-gray-200 rounded-2xl shadow-2xs overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
            <div class="px-6 py-4 bg-amber-500 text-white font-bold text-sm">
                {{ __('Modifier les informations ou le statut du dépôt') }}
            </div>

            <form method="POST" action="{{ route('data.update', $data) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-5">
                    <!-- Référence & Période -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="edit-reference"
                                class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                                {{ __('Référence') }} <span class="text-red-600">*</span>
                            </label>
                            <input type="text" id="edit-reference" name="reference"
                                value="{{ old('reference', $data->reference) }}" required
                                class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                            @error('reference')
                                <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="edit-periode"
                                class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                                {{ __('Période') }}
                            </label>
                            <input type="text" id="edit-periode" name="periode"
                                value="{{ old('periode', $data->periode) }}"
                                placeholder="{{ __('ex: 2026-Q4, Nov 2026...') }}"
                                class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                            @error('periode')
                                <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Titre -->
                    <div>
                        <label for="edit-titre" class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('Titre') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="text" id="edit-titre" name="titre" value="{{ old('titre', $data->titre) }}"
                            required
                            class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                        @error('titre')
                            <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Partenaire & Statut -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="edit-partenaire"
                                class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                                {{ __('Partenaire') }} <span class="text-red-600">*</span>
                            </label>
                            <select id="edit-partenaire" name="partenaire_id" required
                                class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                                @foreach ($partenaires as $partenaire)
                                    <option value="{{ $partenaire->id }}" @selected(old('partenaire_id', $data->partenaire_id) == $partenaire->id)>
                                        {{ $partenaire->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('partenaire_id')
                                <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="edit-statut"
                                class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                                {{ __('Statut du dépôt') }} <span class="text-red-600">*</span>
                            </label>
                            <select id="edit-statut" name="statut" required
                                class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                                @foreach (\App\Enums\DataStatus::cases() as $statusCase)
                                    <option value="{{ $statusCase->value }}" @selected(old('statut', $data->statut?->value) === $statusCase->value)>
                                        {{ $statusCase->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('statut')
                                <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Remplacer le fichier -->
                    <div>
                        <label for="edit-fichier"
                            class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('Remplacer le fichier') }}
                            <span
                                class="text-xs font-normal text-gray-400">({{ __('Optionnel — Actuel : ') . $data->fichier_nom }})</span>
                        </label>
                        <input type="file" id="edit-fichier" name="fichier" accept=".csv,.txt,.xlsx,.xls,.json"
                            class="block w-full text-sm text-gray-700 bg-white border border-gray-300 rounded-lg cursor-pointer file:me-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-300">
                        @error('fichier')
                            <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="edit-description"
                            class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('Description') }}
                        </label>
                        <textarea id="edit-description" name="description" rows="3"
                            class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">{{ old('description', $data->description) }}</textarea>
                        @error('description')
                            <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Motif de rejet / Observation -->
                    <div>
                        <label for="edit-motif" class="block text-sm font-semibold mb-1.5 text-gray-800 dark:text-white">
                            {{ __('Motif de rejet / Observation') }}
                        </label>
                        <textarea id="edit-motif" name="motif_rejet" rows="2"
                            placeholder="{{ __('Renseigner un motif si le dépôt est rejeté ou nécessite une correction...') }}"
                            class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">{{ old('motif_rejet', $data->motif_rejet) }}</textarea>
                        @error('motif_rejet')
                            <p class="text-xs font-medium text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Pied du formulaire -->
                <div
                    class="flex justify-end items-center gap-x-3 py-4 px-6 border-t border-gray-200 bg-gray-50 dark:bg-neutral-800/80 dark:border-neutral-700">
                    <button type="button" @click="editing = false"
                        class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 transition-colors cursor-pointer dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-300">
                        {{ __('Annuler') }}
                    </button>
                    <button type="submit"
                        class="py-2.5 px-5 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 shadow-2xs transition-colors cursor-pointer">
                        <x-fas-save class="size-4" />
                        {{ __('Enregistrer les modifications') }}
                    </button>
                </div>
            </form>

        </div>
        <!-- MODALE DE VALIDATION / REJET / PUBLICATION -->
        <div x-show="statusModal" x-transition.opacity class="fixed inset-0 z-50 bg-gray-900/60 backdrop-blur-xs"
            style="display: none;"></div>

        <div x-show="statusModal" x-transition
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" style="display: none;">

            <div @click.away="statusModal = false"
                class="w-full max-w-lg bg-white border border-gray-200 rounded-2xl shadow-xl dark:bg-neutral-800 dark:border-neutral-700 overflow-hidden">

                <!-- En-tête dynamique selon l'action -->
                <div :class="{
                    'bg-emerald-700': targetStatus === '{{ \App\Enums\DataStatus::VALIDE->value }}',
                    'bg-rose-600': targetStatus === '{{ \App\Enums\DataStatus::REJETE->value }}',
                    'bg-sky-600': targetStatus === '{{ \App\Enums\DataStatus::PUBLIE->value }}'
                }"
                    class="flex justify-between items-center py-4 px-6 text-white">
                    <h3 class="text-base font-bold">
                        <span
                            x-show="targetStatus === '{{ \App\Enums\DataStatus::VALIDE->value }}'">{{ __('Valider le dépôt de données') }}</span>
                        <span
                            x-show="targetStatus === '{{ \App\Enums\DataStatus::REJETE->value }}'">{{ __('Rejeter le dépôt de données') }}</span>
                        <span
                            x-show="targetStatus === '{{ \App\Enums\DataStatus::PUBLIE->value }}'">{{ __('Confirmer la publication') }}</span>
                    </h3>
                    <button type="button" @click="statusModal = false"
                        class="text-white/80 hover:text-white cursor-pointer">✕</button>
                </div>

                <form method="POST" action="{{ route('data.status', $data) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="statut" :value="targetStatus">

                    <div class="p-6 space-y-4">
                        <!-- Message de confirmation pour la validation -->
                        <div x-show="targetStatus === '{{ \App\Enums\DataStatus::VALIDE->value }}'"
                            class="text-sm text-gray-700 dark:text-neutral-300">
                            <p>{{ __('Êtes-vous sûr de vouloir valider ce dépôt de données ? Le motif de rejet éventuel sera supprimé.') }}
                            </p>
                        </div>

                        <!-- Message de confirmation pour la publication -->
                        <div x-show="targetStatus === '{{ \App\Enums\DataStatus::PUBLIE->value }}'"
                            class="text-sm text-gray-700 dark:text-neutral-300">
                            <p>{{ __('Êtes-vous sûr de vouloir publier ce jeu de données ? Il deviendra visible sur le portail de diffusion.') }}
                            </p>
                        </div>

                        <!-- Champ Motif de rejet (affiché UNIQUEMENT lors d'un rejet) -->
                        <div x-show="targetStatus === '{{ \App\Enums\DataStatus::REJETE->value }}'">
                            <label for="modal-motif"
                                class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                                {{ __('Motif du rejet') }} <span class="text-red-600">*</span>
                            </label>
                            <textarea id="modal-motif" name="motif_rejet" rows="4"
                                :required="targetStatus === '{{ \App\Enums\DataStatus::REJETE->value }}'"
                                placeholder="{{ __('Expliquez les anomalies constatées dans le fichier...') }}"
                                class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">{{ old('motif_rejet', $data->motif_rejet) }}</textarea>
                            @error('motif_rejet')
                                <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Pied de modale -->
                    <div
                        class="flex justify-end items-center gap-3 py-3.5 px-6 border-t border-gray-200 bg-gray-50 dark:bg-neutral-800 dark:border-neutral-700">
                        <button type="button" @click="statusModal = false"
                            class="py-2 px-4 text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 cursor-pointer">
                            {{ __('Annuler') }}
                        </button>

                        <button type="submit"
                            :class="{
                                'bg-emerald-700 hover:bg-emerald-800': targetStatus === '{{ \App\Enums\DataStatus::VALIDE->value }}',
                                'bg-rose-600 hover:bg-rose-700': targetStatus === '{{ \App\Enums\DataStatus::REJETE->value }}',
                                'bg-sky-600 hover:bg-sky-700': targetStatus === '{{ \App\Enums\DataStatus::PUBLIE->value }}'
                            }"
                            class="py-2 px-5 text-sm font-semibold rounded-lg text-white shadow-2xs transition-colors cursor-pointer">
                            <span
                                x-show="targetStatus === '{{ \App\Enums\DataStatus::VALIDE->value }}'">{{ __('Confirmer la validation') }}</span>
                            <span
                                x-show="targetStatus === '{{ \App\Enums\DataStatus::REJETE->value }}'">{{ __('Confirmer le rejet') }}</span>
                            <span
                                x-show="targetStatus === '{{ \App\Enums\DataStatus::PUBLIE->value }}'">{{ __('Confirmer la publication') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
