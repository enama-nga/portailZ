<div x-data="{ open: false }"
     @open-user-modal.window="open = true"
     @close-user-modal.window="open = false"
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
                        {{ $userId ? __('Edit User') : __('New User') }}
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
                    <!-- Champ Name -->
                    <div>
                        <label for="user-name" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Name') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="text"
                               id="user-name"
                               wire:model="name"
                               placeholder="{{ __('Enter name...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('name'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('name'),
                               ])>
                        @error('name')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Email -->
                    <div>
                        <label for="user-email" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Email') }}
                        </label>
                        <input type="text"
                               id="user-email"
                               wire:model="email"
                               placeholder="{{ __('Enter email...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('email'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('email'),
                               ])>
                        @error('email')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Password -->
                    <div>
                        <label for="user-password" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Password') }}
                        </label>
                        <input type="password"
                                   id="user-password"
                                   wire:model="password"
                                   placeholder="{{ __('••••••••') }}"
                                   @class([
                                       'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                       'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('password'),
                                       'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('password'),
                                   ])>
                            @error('password')
                                <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                            @enderror
                    </div>

                    <!-- Champ Partenaire -->
                    <div>
                        <label for="user-partenaire" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Partenaire') }}
                        </label>
                         <select id="user-partenaire"
                                    wire:model="partenaire"
                                    @class([
                                        'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                        'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('partenaire'),
                                        'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('partenaire'),
                                    ])>
                                <option value="">{{ __('-- Aucun partenaire (Interne INS) --') }}</option>
                                @foreach ($partenaires as $item)
                                    <option value="{{ $item->id }}">{{ $item->nom }}</option>
                                @endforeach
                            </select>
                             @error('partenaire')
                                <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                            @enderror
                    </div>

                    <!-- Champ Active -->
                    <div class="pt-1">
                        <label for="user-active" class="inline-flex items-center gap-3 cursor-pointer">
                            <input type="checkbox"
                                   id="user-active"
                                   wire:model="active"
                                   class="size-5 rounded-sm border-gray-300 text-emerald-600 focus:ring-emerald-600">
                            <span class="text-sm font-semibold text-gray-800 dark:text-white">{{ __('Active') }}</span>
                        </label>
                        @error('active')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Champ Role -->
                    <div>
                        <label for="user-role" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Role') }}
                        </label>
                        <select id="user-role"
                                    wire:model="role"
                                    @class([
                                        'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                        'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('role'),
                                        'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('role'),
                                    ])>
                                <option value="">{{ __('-- Sélectionner un rôle --') }}</option>
                                @foreach ($roles as $r)
                                    <option value="{{ $r->id }}">{{ ucfirst(str_replace('_', ' ', $r->nom)) }}</option>
                                @endforeach
                            </select>
                            @error('role')
                                <p class="text-xs font-medium text-red-600 mt-1.5">{{ $message }}</p>
                            @enderror
                    </div>

                    <!-- Champ Lang -->
                    <div>
                        <label for="user-lang" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('Lang') }}
                        </label>
                        <input type="text"
                               id="user-lang"
                               wire:model="lang"
                               placeholder="{{ __('Enter lang...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !$errors->has('lang'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => $errors->has('lang'),
                               ])>
                        @error('lang')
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
                            {{ $userId ? __('Update') : __('Save') }}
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
