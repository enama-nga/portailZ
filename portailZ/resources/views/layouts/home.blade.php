@extends('layouts.app')

@section('title', __('Accueil - Catalogue des données publiées'))

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-gray-200 rounded-xl shadow-2xs p-6 dark:bg-neutral-800 dark:border-neutral-700">
        {{-- En-tête --}}
        <div class="pb-5 mb-5 border-b border-gray-200 dark:border-neutral-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">
                    {{ __('Catalogue des données publiées') }}
                </h1>
                <p class="text-sm text-gray-500 dark:text-neutral-400 mt-1">
                    {{ __('Consultez et téléchargez l\'ensemble des jeux de données officiels validés et publiés.') }}
                </p>
            </div>
        </div>

        {{-- Tableau DataTable des données publiées --}}
        <div class="overflow-x-auto">
            {{ $dataTable->table(['class' => 'min-w-full divide-y divide-gray-200 dark:divide-neutral-700']) }}
        </div>
    </div>
</div>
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
