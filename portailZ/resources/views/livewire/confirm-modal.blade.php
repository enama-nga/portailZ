<div>
    @if ($show)
        <!-- Arrière-plan flouté -->
        <div class="fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-xs transition-opacity" wire:click="close"></div>

        <!-- Conteneur de la modale -->
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            @keydown.escape.window="$wire.close()">

            <div class="w-full max-w-md bg-white border border-gray-200 rounded-xl shadow-lg dark:bg-neutral-800 dark:border-neutral-700"
                @click.stop>

                <div class="p-6">
                    <div class="flex items-start gap-4">
                        <!-- Icône selon la variante -->
                        <div @class([
                            'shrink-0 size-11 inline-flex justify-center items-center rounded-full',
                            'bg-red-100 text-red-600 dark:bg-red-500/20 dark:text-red-400' =>
                                $variant === 'danger',
                            'bg-amber-100 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400' =>
                                $variant === 'warning',
                            'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400' =>
                                $variant === 'primary',
                        ])>
                            <svg class="size-5" xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                <path d="M12 9v4" />
                                <path d="M12 17h.01" />
                            </svg>
                        </div>

                        <!-- Texte -->
                        <div class="flex-1">
                            <h3 class="text-base font-bold text-gray-800 dark:text-white">
                                {{ $title }}
                            </h3>
                            <p class="mt-1.5 text-sm text-gray-600 dark:text-neutral-400">
                                {{ $message }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div
                    class="flex justify-end items-center gap-x-2.5 py-3.5 px-6 border-t border-gray-200 bg-gray-50/60 rounded-b-xl dark:bg-neutral-800 dark:border-neutral-700">
                    <button type="button" wire:click="close"
                        class="py-2 px-3.5 inline-flex items-center text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300 cursor-pointer">
                        {{ $cancelLabel }}
                    </button>

                    <button type="button" wire:click="confirm"
                        class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 focus:outline-hidden transition-colors cursor-pointer">
                        <span wire:loading.remove wire:target="confirm">{{ $confirmLabel }}</span>
                        <span wire:loading wire:target="confirm">{{ __('main.processing') }}</span>
                    </button>
                </div>

            </div>
        </div>
    @endif
</div>
