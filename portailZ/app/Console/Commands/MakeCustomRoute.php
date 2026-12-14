<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCustomRoute extends Command
{
    protected $signature = 'make:custom-route 
                            {model : Le nom du modèle (ex: Environment)}';

    protected $description = 'Ajoute la route index du contrôleur dans routes/web.php';

    public function handle(): int
    {
        $modelName = Str::studly($this->argument('model'));
        $controllerName = "{$modelName}Controller";
        $routeSlug = Str::kebab(Str::pluralStudly($modelName));
        $routeName = "{$routeSlug}.index";

        $webRoutesPath = base_path('routes/web.php');
        $content = File::get($webRoutesPath);

        if (str_contains($content, "'{$routeName}'")) {
            $this->warn("La route [{$routeName}] existe déjà dans routes/web.php.");
            return self::SUCCESS;
        }

        // 1. Ajouter l'import "use App\Http\Controllers\..." en haut du fichier s'il est absent
        $useStatement = "use App\\Http\\Controllers\\{$controllerName};";
        if (! str_contains($content, $useStatement)) {
            $content = preg_replace(
                '/^(<\?php\s+)/',
                "$1\n{$useStatement}\n",
                $content,
                1
            );
        }

        // 2. Ajouter la définition de la route à la fin de routes/web.php
        $routeLine = "\nRoute::get('/{$routeSlug}', [{$controllerName}::class, 'index'])->name('{$routeName}');\n";
        $content .= $routeLine;

        File::put($webRoutesPath, $content);

        $this->info("Route ajoutée avec succès : Route::get('/{$routeSlug}', [{$controllerName}::class, 'index'])->name('{$routeName}');");

        return self::SUCCESS;
    }
}
