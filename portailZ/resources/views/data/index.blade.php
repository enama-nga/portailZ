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
                    title:  @json(__('data.index.confirm_deletion')),
                    message: @json(__('data.index.confirm_delete_record')),
                    dispatchEvent: 'deleteRecord',
                    dispatchParams: {
                        id: id
                    },
                    confirmLabel:  @json(__('data.index.confirm')),
                    variant: 'danger'
                });
            };
        });
    </script>
@endpush
