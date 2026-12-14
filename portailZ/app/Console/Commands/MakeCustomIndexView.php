<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCustomIndexView extends Command
{
    protected $signature = 'make:custom-index-view 
                            {model : Le nom du modèle (ex: Environment)} 
                            {--force : Écraser la vue si elle existe déjà}';

    protected $description = 'Génère la vue Blade index.blade.php avec DataTable et intégration Livewire';

    public function handle(): int
    {
        $modelName = Str::studly($this->argument('model'));
        $viewFolder = Str::kebab(Str::pluralStudly($modelName));
        $dirPath = resource_path("views/{$viewFolder}");
        $filePath = "{$dirPath}/index.blade.php";

        if (File::exists($filePath) && ! $this->option('force')) {
            $this->error("La vue views/{$viewFolder}/index.blade.php existe déjà ! Utilisez --force pour l'écraser.");
            return self::FAILURE;
        }

        File::ensureDirectoryExists($dirPath);

        $stub = $this->buildView($modelName);
        File::put($filePath, $stub);

        $this->info("Vue Index créée avec succès : resources/views/{$viewFolder}/index.blade.php");
        return self::SUCCESS;
    }

    protected function buildView(string $modelName): string
    {
        $pluralTitle = Str::headline(Str::pluralStudly($modelName));
        $pluralLower = Str::lower($pluralTitle);
        $kebabName = Str::kebab($modelName);
        $tableId = Str::camel(Str::plural($modelName)) . 'Table';

        return <<<BLADE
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
                                {{ __('{$pluralTitle}') }}
                            </h2>
                            <p class="text-sm text-gray-500 dark:text-neutral-400 mt-1">
                                {{ __('Gestion des {$pluralLower}') }}
                            </p>
                        </div>

                        {{-- Create Button --}}
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <button type="button" onclick="Livewire.dispatch('createRecord')"
                                class="py-2 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 focus:outline-hidden transition-colors cursor-pointer">
                                <x-fas-plus class="w-3.5 h-3.5" />
                                {{ __('New') }}
                            </button>
                        </div>
                    </div>

                    {{-- DataTable --}}
                    <div class="overflow-x-auto">
                        {{ \$dataTable->table(['class' => 'min-w-full divide-y divide-gray-200 dark:divide-neutral-700']) }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    @livewire('{$kebabName}-form')
@endsection

@push('scripts')
    {{ \$dataTable->scripts(attributes: ['type' => 'module']) }}

    <script type="module">
        document.addEventListener('livewire:init', function() {
            Livewire.on('refresh-table', function() {
                if (window.LaravelDataTables && window.LaravelDataTables['{$tableId}']) {
                    window.LaravelDataTables['{$tableId}'].ajax.reload(null, false);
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
                    window.LaravelDataTables['{$tableId}'].search(query).draw();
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

BLADE;
    }
}
