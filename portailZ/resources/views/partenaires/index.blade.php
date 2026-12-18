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
                                {{ __('partenaire.title') }}
                            </h2>
                            <p class="text-sm text-gray-500 dark:text-neutral-400 mt-1">
                                {{ __('partenaire.subtitle') }}
                            </p>
                        </div>

                        {{-- Create Button --}}
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <button type="button" onclick="Livewire.dispatch('createRecord')"
                                class="py-2 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 focus:outline-hidden transition-colors cursor-pointer">
                                <x-fas-plus class="w-3.5 h-3.5" />
                                {{ __('partenaire.new') }}
                            </button>
                        </div>
                    </div>

                    {{-- DataTable --}}
                    <div class="overflow-x-auto">
                        {{ $dataTable->table(['class' => 'min-w-full divide-y divide-gray-200 dark:divide-neutral-700']) }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    @livewire('partenaire-form')
@endsection

@push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}

    <script type="module">
        document.addEventListener('livewire:init', function() {
            Livewire.on('refresh-table', function() {
                if (window.LaravelDataTables && window.LaravelDataTables['partenairesTable']) {
                    window.LaravelDataTables['partenairesTable'].ajax.reload(null, false);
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
                    window.LaravelDataTables['partenairesTable'].search(query).draw();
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
                    title: "{{ __('Confirm Deletion') }}",
                    message: "{{ __('Are you sure you want to delete this record?') }}",
                    dispatchEvent: 'deleteRecord',
                    dispatchParams: {
                        id: id
                    },
                    confirmLabel: "{{ __('Confirm') }}",
                    variant: 'danger'
                });
            };
        });
    </script>
@endpush
