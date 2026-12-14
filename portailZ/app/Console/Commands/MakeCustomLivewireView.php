<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCustomLivewireView extends Command
{
    protected $signature = 'make:custom-livewire-view 
                            {model : Le nom du modèle (ex: Environment)} 
                            {fields* : Les champs au format nom:type (ex: name:string description:string)}
                            {--force : Écraser la vue si elle existe déjà}';

    protected $description = 'Génère la vue Blade modale pour un composant Livewire Form';

    public function handle(): int
    {
        $modelName = Str::studly($this->argument('model'));
        $rawFields = $this->argument('fields');
        $kebabName = Str::kebab($modelName);

        $dirPath = resource_path('views/livewire');
        $filePath = "{$dirPath}/{$kebabName}-form.blade.php";

        if (File::exists($filePath) && ! $this->option('force')) {
            $this->error("La vue views/livewire/{$kebabName}-form.blade.php existe déjà ! Utilisez --force pour l'écraser.");
            return self::FAILURE;
        }

        File::ensureDirectoryExists($dirPath);

        $parsedFields = collect($rawFields)->map(function ($field) {
            [$name, $type] = array_pad(explode(':', $field), 2, 'string');
            return [
                'name' => trim($name),
                'type' => trim($type) ?: 'string',
            ];
        })->all();

        $stub = $this->buildView($modelName, $parsedFields);
        File::put($filePath, $stub);

        $this->info("Vue Livewire Form créée avec succès : resources/views/livewire/{$kebabName}-form.blade.php");
        return self::SUCCESS;
    }

    protected function buildView(string $modelName, array $fields): string
    {
        $kebabName = Str::kebab($modelName);
        $camelId = Str::camel($modelName) . 'Id';
        $modelHeadline = Str::headline($modelName);

        $inputsHtml = collect($fields)->map(function ($f, $index) use ($kebabName) {
            $name = $f['name'];
            $type = $f['type'];
            $label = Str::headline($name);
            $inputId = "{$kebabName}-{$name}";
            $requiredStar = $index === 0 ? " <span class=\"text-red-600\">*</span>" : '';

            // 1. Champ Booléen (Case à cocher)
            if ($type === 'boolean') {
                return <<<BLADE
                    <!-- Champ {$label} -->
                    <div class="pt-1">
                        <label for="{$inputId}" class="inline-flex items-center gap-3 cursor-pointer">
                            <input type="checkbox"
                                   id="{$inputId}"
                                   wire:model="{$name}"
                                   class="size-5 rounded-sm border-gray-300 text-emerald-600 focus:ring-emerald-600">
                            <span class="text-sm font-semibold text-gray-800 dark:text-white">{{ __('{$label}') }}</span>
                        </label>
                        @error('{$name}')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ \$message }}</p>
                        @enderror
                    </div>
BLADE;
            }

            // 2. Champ Texte long (Textarea)
            if ($type === 'text' || in_array($name, ['description', 'notes', 'comment', 'summary'])) {
                return <<<BLADE
                    <!-- Champ {$label} -->
                    <div>
                        <label for="{$inputId}" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('{$label}') }}{$requiredStar}
                        </label>
                        <textarea id="{$inputId}"
                                  wire:model="{$name}"
                                  rows="4"
                                  placeholder="{{ __('Enter {$name}...') }}"
                                  @class([
                                      'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                      'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !\$errors->has('{$name}'),
                                      'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => \$errors->has('{$name}'),
                                  ])></textarea>
                        @error('{$name}')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ \$message }}</p>
                        @enderror
                    </div>
BLADE;
            }

            // 3. Champ Standard (Input text / number)
            $inputType = in_array($type, ['integer', 'bigInteger', 'decimal', 'float']) ? 'number' : 'text';

            return <<<BLADE
                    <!-- Champ {$label} -->
                    <div>
                        <label for="{$inputId}" class="block text-sm font-semibold mb-2 text-gray-800 dark:text-white">
                            {{ __('{$label}') }}{$requiredStar}
                        </label>
                        <input type="{$inputType}"
                               id="{$inputId}"
                               wire:model="{$name}"
                               placeholder="{{ __('Enter {$name}...') }}"
                               @class([
                                   'py-2.5 px-4 block w-full rounded-lg text-sm bg-white text-gray-900 shadow-2xs transition-colors focus:outline-hidden focus:ring-2 dark:bg-neutral-900 dark:text-neutral-200',
                                   'border border-gray-300 focus:border-emerald-600 focus:ring-emerald-600/20 dark:border-neutral-600' => !\$errors->has('{$name}'),
                                   'border-2 border-red-500 focus:border-red-600 focus:ring-red-600/20' => \$errors->has('{$name}'),
                               ])>
                        @error('{$name}')
                            <p class="text-xs font-medium text-red-600 mt-1.5">{{ \$message }}</p>
                        @enderror
                    </div>
BLADE;
        })->implode("\n\n");

        return <<<BLADE
<div x-data="{ open: false }"
     @open-{$kebabName}-modal.window="open = true"
     @close-{$kebabName}-modal.window="open = false"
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
                        {{ \${$camelId} ? __('Edit {$modelHeadline}') : __('New {$modelHeadline}') }}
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
{$inputsHtml}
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
                            {{ \${$camelId} ? __('Update') : __('Save') }}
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

BLADE;
    }
}
