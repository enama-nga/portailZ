<div x-data="{ open: false }"
     @open-data-modal.window="open = true"
     @close-data-modal.window="open = false"
     @keydown.escape.window="open = false">

    <!-- Arrière-plan flouté (Backdrop) -->
    <div x-show="open"
         x-transition.opacity
         class="fixed inset-0 z-50 bg-gray-900/60 backdrop-blur-xs"
         style="display: none;"></div>

    <!-- Conteneur de la modale -->
    <div x-show="open"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
         style="display: none;">

        <!-- Large Modal : max-w-3xl -->
        <div @click.away="open = false"
             class="w-full max-w-3xl bg-white border border-gray-200 rounded-2xl shadow-xl dark:bg-neutral-800 dark:border-neutral-700 overflow-hidden">

            <!-- En-tête de la modale -->
            <div class="flex justify-between items-center py-4 px-6 bg-emerald-700 text-white">
                <div class="flex items-center gap-2.5">
                    <span class="size-2.5 rounded-full bg-emerald-300"></span>
                    <h3 class="text-lg font-bold">
                        {{ $dataId ? __('Edit Data') : __('New Data') }}
                    </h3>
                </div>
                <button type="button"
                        @click="open = false"
                        class="size-8 inline-flex justify-center items-center rounded-lg text-emerald-100 hover:bg-emerald-800 hover:text-white transition-colors cursor-pointer">
                    <span class="sr-only">{{ __('Close') }}</span>
                    <svg class="size-4" xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Formulaire Livewire -->
            <form wire:submit="save">
                <div class="p-6 space-y-5">
                    <!-- Champ Reference -->
                    <div>
                        <label for="data-reference" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Reference') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="text"
                               id="data-reference"
                               wire:model="reference"
                               placeholder="{{ __('Enter reference...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('reference'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('reference'),
                               ])>
                        @error('reference')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Titre -->
                    <div>
                        <label for="data-titre" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Titre') }}
                        </label>
                        <input type="text"
                               id="data-titre"
                               wire:model="titre"
                               placeholder="{{ __('Enter titre...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('titre'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('titre'),
                               ])>
                        @error('titre')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Description -->
                    <div>
                        <label for="data-description" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Description') }}
                        </label>
                        <textarea id="data-description"
                                  wire:model="description"
                                  rows="4"
                                  placeholder="{{ __('Enter description...') }}"
                                  @class([
                                      'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                      'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('description'),
                                      'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('description'),
                                  ])></textarea>
                        @error('description')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Fichier Nom -->
                    <div>
                        <label for="data-fichier_nom" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Fichier Nom') }}
                        </label>
                        <input type="text"
                               id="data-fichier_nom"
                               wire:model="fichier_nom"
                               placeholder="{{ __('Enter fichier_nom...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('fichier_nom'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('fichier_nom'),
                               ])>
                        @error('fichier_nom')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Fichier Taille -->
                    <div>
                        <label for="data-fichier_taille" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Fichier Taille') }}
                        </label>
                        <input type="number"
                               id="data-fichier_taille"
                               wire:model="fichier_taille"
                               placeholder="{{ __('Enter fichier_taille...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('fichier_taille'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('fichier_taille'),
                               ])>
                        @error('fichier_taille')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Extension -->
                    <div>
                        <label for="data-extension" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Extension') }}
                        </label>
                        <input type="text"
                               id="data-extension"
                               wire:model="extension"
                               placeholder="{{ __('Enter extension...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('extension'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('extension'),
                               ])>
                        @error('extension')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Nombre Lignes -->
                    <div>
                        <label for="data-nombre_lignes" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Nombre Lignes') }}
                        </label>
                        <input type="number"
                               id="data-nombre_lignes"
                               wire:model="nombre_lignes"
                               placeholder="{{ __('Enter nombre_lignes...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('nombre_lignes'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('nombre_lignes'),
                               ])>
                        @error('nombre_lignes')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Periode -->
                    <div>
                        <label for="data-periode" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Periode') }}
                        </label>
                        <input type="text"
                               id="data-periode"
                               wire:model="periode"
                               placeholder="{{ __('Enter periode...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('periode'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('periode'),
                               ])>
                        @error('periode')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Statut -->
                    <div>
                        <label for="data-statut" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Statut') }}
                        </label>
                        <input type="text"
                               id="data-statut"
                               wire:model="statut"
                               placeholder="{{ __('Enter statut...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('statut'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('statut'),
                               ])>
                        @error('statut')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Motif Rejet -->
                    <div>
                        <label for="data-motif_rejet" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Motif Rejet') }}
                        </label>
                        <textarea id="data-motif_rejet"
                                  wire:model="motif_rejet"
                                  rows="4"
                                  placeholder="{{ __('Enter motif_rejet...') }}"
                                  @class([
                                      'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                      'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('motif_rejet'),
                                      'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('motif_rejet'),
                                  ])></textarea>
                        @error('motif_rejet')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Partenaire Id -->
                    <div>
                        <label for="data-partenaire_id" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Partenaire Id') }}
                        </label>
                        <input type="number"
                               id="data-partenaire_id"
                               wire:model="partenaire_id"
                               placeholder="{{ __('Enter partenaire_id...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('partenaire_id'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('partenaire_id'),
                               ])>
                        @error('partenaire_id')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ User Id -->
                    <div>
                        <label for="data-user_id" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('User Id') }}
                        </label>
                        <input type="number"
                               id="data-user_id"
                               wire:model="user_id"
                               placeholder="{{ __('Enter user_id...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('user_id'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('user_id'),
                               ])>
                        @error('user_id')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Pied de la modale (Boutons) -->
                <div class="flex justify-end items-center gap-x-3 py-4 px-6 border-t border-gray-200 bg-gray-50 dark:bg-neutral-800/80 dark:border-neutral-700">
                    <button type="button"
                            @click="open = false"
                            class="py-2.5 px-4 inline-flex items-center text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 transition-colors cursor-pointer dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-300">
                        {{ __('Cancel') }}
                    </button>

                    <button type="submit"
                            class="py-2.5 px-5 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 disabled:opacity-50 shadow-2xs transition-colors cursor-pointer">
                        <span wire:loading.remove wire:target="save">
                            {{ $dataId ? __('Update') : __('Save') }}
                        </span>
                        <span wire:loading wire:target="save">
                            {{ __('Saving...') }}
                        </span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
