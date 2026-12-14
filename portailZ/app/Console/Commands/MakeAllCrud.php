<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeAllCrud extends Command
{
    protected $signature = 'make:all-crud 
                            {model : Le nom du modèle (ex: Partenaire)} 
                            {fields* : Les champs au format nom:type (ex: nom:string description:text secteur:string status:string pointsfocaux:string)}
                            {--force : Écraser les fichiers existants}';

    protected $description = 'Exécute toutes les commandes custom (model, datatable, controller, request, livewire, views et route)';

    public function handle(): int
    {
        $modelName = Str::studly($this->argument('model'));
        $rawFields = $this->argument('fields');
        $forceOption = $this->option('force') ? ['--force' => true] : [];

        // Extraction uniquement des noms de colonnes (sans :type) pour make:custom-datatable
        $columnNames = collect($rawFields)
            ->map(fn ($field) => trim(explode(':', $field)[0]))
            ->all();

        $this->info("Génération du CRUD complet pour [{$modelName}]...");

        // 1. Modèle + Migration
        $this->call('make:custom-model', array_merge([
            'model' => $modelName,
            'fields' => $rawFields,
        ], $forceOption));

        // 2. DataTable
        $this->call('make:custom-datatable', array_merge([
            'model' => $modelName,
            'columns' => $columnNames,
        ], $forceOption));

        // 3. Contrôleur
        $this->call('make:custom-controller', array_merge([
            'model' => $modelName,
        ], $forceOption));

        // 4. Form Request
        $this->call('make:custom-request', array_merge([
            'model' => $modelName,
            'fields' => $rawFields,
        ], $forceOption));

        // 5. Classe Livewire Form
        $this->call('make:custom-livewire', array_merge([
            'model' => $modelName,
            'fields' => $rawFields,
        ], $forceOption));

        // 6. Vue Index (DataTable)
        $this->call('make:custom-index-view', array_merge([
            'model' => $modelName,
        ], $forceOption));

        // 7. Vue Modale Livewire Form
        $this->call('make:custom-livewire-view', array_merge([
            'model' => $modelName,
            'fields' => $rawFields,
        ], $forceOption));

        // 8. Route dans routes/web.php
        $this->call('make:custom-route', [
            'model' => $modelName,
        ]);

        $this->newLine();
        $this->info("Toutes les commandes pour [{$modelName}] ont été exécutées avec succès !");
        $this->line("Exécutez maintenant : <comment>php artisan migrate</comment>");

        return self::SUCCESS;
    }
}
