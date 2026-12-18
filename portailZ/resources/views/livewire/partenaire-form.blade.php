<div x-data="{ open: false }"
     @open-partenaire-modal.window="open = true"
     @close-partenaire-modal.window="open = false"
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
                        {{ $partenaireId ? __('partenaire.edit_title') : __('partenaire.new_title') }}
                    </h3>
                </div>
                <button type="button"
                        @click="open = false"
                        class="size-8 inline-flex justify-center items-center rounded-lg text-emerald-100 hover:bg-emerald-800 hover:text-white transition-colors cursor-pointer">
                    <span class="sr-only">{{ __('partenaire.close') }}</span>
                    <svg class="size-4" xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Formulaire Livewire -->
            <form wire:submit="save">
                <div class="p-6 space-y-5">
                    <!-- Champ Nom -->
                    <div>
                        <label for="partenaire-nom" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('partenaire.name') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="text"
                               id="partenaire-nom"
                               wire:model="nom"
                               placeholder="{{ __('partenaire.name_placeholder') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('nom'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('nom'),
                               ])>
                        @error('nom')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Description -->
                    <div>
                        <label for="partenaire-description" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('partenaire.description') }}
                        </label>
                        <textarea id="partenaire-description"
                                  wire:model="description"
                                  rows="4"
                                  placeholder="{{ __('partenaire.description_placeholder') }}"
                                  @class([
                                      'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                      'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('description'),
                                      'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('description'),
                                  ])></textarea>
                        @error('description')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Secteur -->
                    <div>
                        <label for="partenaire-secteur" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('partenaire.sector') }}
                        </label>
                        <input type="text"
                               id="partenaire-secteur"
                               wire:model="secteur"
                               placeholder="{{ __('partenaire.sector_placeholder') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('secteur'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('secteur'),
                               ])>
                        @error('secteur')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Status -->
                    <div>
                        <label for="partenaire-status" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('partenaire.status') }}
                        </label>
                        <input type="text"
                               id="partenaire-status"
                               wire:model="status"
                               placeholder="{{ __('partenaire.status_placeholder') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('status'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('status'),
                               ])>
                        @error('status')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Pointsfocaux -->
                    <div>
                        <label for="partenaire-pointsfocaux" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                             {{ __('partenaire.focal_points') }}
                        </label>
                        <input type="text"
                               id="partenaire-pointsfocaux"
                               wire:model="pointsfocaux"
                               placeholder="{{ __('partenaire.focal_points_placeholder') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('pointsfocaux'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('pointsfocaux'),
                               ])>
                        @error('pointsfocaux')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Pied de la modale (Boutons) -->
                <div class="flex justify-end items-center gap-x-3 py-4 px-6 border-t border-gray-200 bg-gray-50 dark:bg-neutral-800/80 dark:border-neutral-700">
                    <button type="button"
                            @click="open = false"
                            class="py-2.5 px-4 inline-flex items-center text-sm font-medium rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 transition-colors cursor-pointer dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-300">
                        {{ __('partenaire.cancel') }}
                    </button>

                    <button type="submit"
                            class="py-2.5 px-5 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 disabled:opacity-50 shadow-2xs transition-colors cursor-pointer">
                        <span wire:loading.remove wire:target="save">
                            {{ $partenaireId ? __('partenaire.update') : __('partenaire.save') }}
                        </span>
                        <span wire:loading wire:target="save">
                             {{ __('partenaire.saving') }}
                        </span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
