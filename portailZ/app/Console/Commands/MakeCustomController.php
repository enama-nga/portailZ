<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCustomController extends Command
{
    protected $signature = 'make:custom-controller 
                            {model : Le nom du modèle (ex: Environment)} 
                            {--force : Écraser le contrôleur s\'il existe déjà}';

    protected $description = 'Génère un contrôleur avec sa méthode index() liée à un DataTable';

    public function handle(): int
    {
        $modelName = Str::studly($this->argument('model'));
        $controllerName = "{$modelName}Controller";
        $dataTableName = "{$modelName}DataTable";
        $viewFolder = Str::kebab(Str::pluralStudly($modelName));

        $filePath = app_path("Http/Controllers/{$controllerName}.php");

        if (File::exists($filePath) && ! $this->option('force')) {
            $this->error("Le contrôleur {$controllerName}.php existe déjà ! Utilisez --force pour l'écraser.");
            return self::FAILURE;
        }

        $stub = <<<PHP
<?php

namespace App\Http\Controllers;

use App\DataTables\\{$dataTableName};

class {$controllerName} extends Controller
{
    public function index({$dataTableName} \$dataTable)
    {
        return \$dataTable->render('{$viewFolder}.index');
    }
}

PHP;

        File::put($filePath, $stub);

        $this->info("Contrôleur créé avec succès : app/Http/Controllers/{$controllerName}.php");
        return self::SUCCESS;
    }
}
