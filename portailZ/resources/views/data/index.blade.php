@extends('layouts.app')

@section('content')
    <div>
        <div class="flex flex-col">
            <div class="-m-1.5 min-w-full inline-block align-middle">
                <div
                    class="bg-white border border-gray-200 rounded-xl shadow-2xs p-6 dark:bg-neutral-800 dark:border-neutral-700">

                    {{-- Header --}}
                    <div
                        class="pb-5 mb-5 border-b border-gray-200 dark:border-neutral-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                                {{ __('data.index.title') }}
                            </h2>
                            <p class="text-sm text-gray-500 dark:text-neutral-400 mt-1">
                                {{ __('data.index.subtitle') }}
                            </p>
                        </div>
                    </div>

                    {{-- Filtres AJAX 
                    <form id="data-filter-form" class="flex flex-wrap items-center gap-2.5">
                        <select id="filter-statut" name="statut"
                            class="py-2 px-3 border border-gray-300 rounded-lg text-sm bg-white text-gray-800 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-200">
                            <option value="">{{ __('data.index.all_statuses') }}</option>
                            @foreach (\App\Enums\DataStatus::cases() as $statusCase)
                                <option value="{{ $statusCase->value }}" @selected(request('statut') === (string) $statusCase->value)>
                                    {{ $statusCase->label() }}
                                </option>
                            @endforeach
                        </select>

                        <input type="text" id="table-search" name="search" value="{{ request('search') }}"
                            placeholder="{{ __('data.index.search_placeholder') }}"
                            class="py-2 px-3 border border-gray-300 rounded-lg text-sm bg-white text-gray-800 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-200">

                        <button type="submit"
                            class="py-2 px-4 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 transition-colors cursor-pointer">
                            <x-fas-search class="size-3.5" />
                        </button>
                    </form>  --}}
                    <div x-data="{ showAdvanced: true }" class="mb-5">
                        {{-- Barre supérieure avec bouton d'ouverture --}}
                        <div class="flex justify-end mb-3">
                            <button type="button" @click="showAdvanced = !showAdvanced"
                                class="py-2 px-3.5 inline-flex items-center gap-2 text-xs font-semibold rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-200 cursor-pointer">
                                <x-fas-filter class="size-3.5 text-emerald-700" />
                                <span>{{ __('data.filter.toggle_button') }}</span>
                            </button>
                        </div>

                        {{-- Panneau de recherche avancée --}}
                        <form id="advanced-filter-form" x-show="showAdvanced" x-transition
                            class="p-5 rounded-xl bg-gray-50 border border-gray-200 dark:bg-neutral-900/60 dark:border-neutral-700 space-y-4">

                            {{-- Ligne 1 : Recherche plein texte dans métadonnées + contenu fichier --}}
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-end">
                                <div class="lg:col-span-2">
                                    <label for="adv-keyword"
                                        class="block text-xs font-semibold uppercase text-gray-600 dark:text-neutral-400 mb-1.5">
                                        {{ __('data.filter.keyword_label') }}
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="adv-keyword"
                                            placeholder="{{ __('data.filter.keyword_placeholder') }}"
                                            class="py-2.5 px-4 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                                    </div>
                                </div>

                                <div class="flex items-center pb-2.5">
                                    <label for="adv-in-content" class="inline-flex items-center gap-2.5 cursor-pointer">
                                        <input type="checkbox" id="adv-in-content" checked
                                            class="size-4 rounded-sm border-gray-300 text-emerald-600 focus:ring-emerald-600">
                                        <span class="text-sm font-medium text-gray-700 dark:text-neutral-300">
                                            {{ __('data.filter.search_in_content') }}
                                        </span>
                                    </label>
                                </div>
                            </div>

                            {{-- Ligne 2 : Partenaire, Statut, Format, Période, Dates --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                                <!-- Partenaire -->
                                <div>
                                    <label for="adv-partenaire"
                                        class="block text-xs font-semibold text-gray-600 dark:text-neutral-400 mb-1">
                                        {{ __('data.filter.partner_label') }}
                                    </label>
                                    <select id="adv-partenaire"
                                        class="py-2 px-3 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-800 focus:border-emerald-600 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                                        <option value="">{{ __('data.filter.all_partners') }}</option>
                                        @foreach (\App\Models\Partenaire::orderBy('nom')->get() as $part)
                                            <option value="{{ $part->id }}">{{ $part->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Statut (masqué sur la page publique des fichiers publiés) -->
                                @if (empty($onlyPublished))
                                    <div>
                                        <label for="adv-statut"
                                            class="block text-xs font-semibold text-gray-600 dark:text-neutral-400 mb-1">
                                            {{ __('data.filter.status_label') }}
                                        </label>
                                        <select id="adv-statut"
                                            class="py-2 px-3 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-800 focus:border-emerald-600 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                                            <option value="">{{ __('data.filter.all_statuses') }}</option>
                                            @foreach (\App\Enums\DataStatus::cases() as $st)
                                                <option value="{{ $st->value }}">{{ $st->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <!-- Format -->
                                <div>
                                    <label for="adv-extension"
                                        class="block text-xs font-semibold text-gray-600 dark:text-neutral-400 mb-1">
                                        {{ __('data.filter.format_label') }}
                                    </label>
                                    <select id="adv-extension"
                                        class="py-2 px-3 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-800 focus:border-emerald-600 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                                        <option value="">{{ __('data.filter.all_formats') }}</option>
                                        <option value="csv">CSV</option>
                                        <option value="xlsx">Excel (XLSX)</option>
                                        <option value="xls">Excel (XLS)</option>
                                        <option value="json">JSON</option>
                                        <option value="txt">TXT</option>
                                    </select>
                                </div>

                                <!-- Période -->
                                <div>
                                    <label for="adv-periode"
                                        class="block text-xs font-semibold text-gray-600 dark:text-neutral-400 mb-1">
                                        {{ __('data.filter.period_label') }}
                                    </label>
                                    <input type="text" id="adv-periode"
                                        placeholder="{{ __('data.filter.period_placeholder') }}"
                                        class="py-2 px-3 block w-full border border-gray-300 rounded-lg text-sm bg-white text-gray-800 focus:border-emerald-600 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                                </div>

                                <!-- Date de dépôt (Du / Au) -->
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label for="adv-date-from"
                                            class="block text-xs font-semibold text-gray-600 dark:text-neutral-400 mb-1">
                                            {{ __('data.filter.date_from') }}
                                        </label>
                                        <input type="date" id="adv-date-from"
                                            class="py-2 px-2 block w-full border border-gray-300 rounded-lg text-xs bg-white text-gray-800 focus:border-emerald-600 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                                    </div>
                                    <div>
                                        <label for="adv-date-to"
                                            class="block text-xs font-semibold text-gray-600 dark:text-neutral-400 mb-1">
                                            {{ __('data.filter.date_to') }}
                                        </label>
                                        <input type="date" id="adv-date-to"
                                            class="py-2 px-2 block w-full border border-gray-300 rounded-lg text-xs bg-white text-gray-800 focus:border-emerald-600 dark:bg-neutral-900 dark:border-neutral-600 dark:text-white">
                                    </div>
                                </div>
                            </div>

                            {{-- Boutons Rechercher & Réinitialiser --}}
                            <div
                                class="flex justify-end items-center gap-2.5 pt-2 border-t border-gray-200 dark:border-neutral-700">
                                <button type="button" id="adv-reset-btn"
                                    class="py-2 px-4 text-xs font-medium rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 transition-colors cursor-pointer dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-300">
                                    {{ __('data.filter.reset') }}
                                </button>
                                <button type="submit"
                                    class="py-2 px-5 inline-flex items-center gap-2 text-xs font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 shadow-2xs transition-colors cursor-pointer">
                                    <x-fas-search class="size-3.5" />
                                    {{ __('data.filter.apply') }}
                                </button>
                            </div>
                        </form>
                    </div>


                    {{-- DataTable --}}
                    <div class="overflow-x-auto">
                        {{ $dataTable->table(['class' => 'min-w-full divide-y divide-gray-200 dark:divide-neutral-700']) }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    @livewire('data-form')
@endsection

@push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}

    <script type="module">
        document.addEventListener('livewire:init', function() {
            Livewire.on('refresh-table', function() {
                if (window.LaravelDataTables && window.LaravelDataTables['dataTable']) {
                    window.LaravelDataTables['dataTable'].ajax.reload(null, false);
                }
            });
        });

        $(document).ready(function() {
            // Recherche personnalisée avec délai (debounce 400ms)
            let searchTimeout;
            $('#table-search').on('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value;
                searchTimeout = setTimeout(function() {
                    window.LaravelDataTables['dataTable'].search(query).draw();
                }, 400);
            });

            // Édition via Livewire
            window.editRecord = function(id) {
                Livewire.dispatch('editRecord', {
                    id: id
                });
            };

            // Suppression via Modale Livewire
            window.deleteRecord = function(id) {
                Livewire.dispatch('openConfirmModal', {
                    title: @json(__('data.index.confirm_deletion')),
                    message: @json(__('data.index.confirm_delete_record')),
                    dispatchEvent: 'deleteRecord',
                    dispatchParams: {
                        id: id
                    },
                    confirmLabel: @json(__('data.index.confirm')),
                    variant: 'danger'
                });
            };
        });

        $(document).ready(function() {
            $('#advanced-filter-form').on('submit', function(e) {
                e.preventDefault();
                window.LaravelDataTables['dataTable'].draw();
            });

            $('#adv-partenaire, #adv-statut, #adv-extension, #adv-date-from, #adv-date-to, #adv-in-content').on(
                'change',
                function() {
                    window.LaravelDataTables['dataTable'].draw();
                });

            $('#adv-reset-btn').on('click', function() {
                $('#advanced-filter-form')[0].reset();
                $('#adv-in-content').prop('checked', true);
                window.LaravelDataTables['dataTable'].draw();
            });
        });
    </script>
@endpush
