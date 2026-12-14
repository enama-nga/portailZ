<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCustomModel extends Command
{
    protected $signature = 'make:custom-model 
                            {model : Le nom du modèle (ex: Environment)} 
                            {fields* : Les champs au format nom:type (ex: name:string description:string)}
                            {--force : Écraser le modèle s\'il existe déjà}';

    protected $description = 'Génère un modèle Eloquent avec SoftDeletes et sa migration associée';

    public function handle(): int
    {
        $modelName = Str::studly($this->argument('model'));
        $rawFields = $this->argument('fields');

        $parsedFields = [];
        foreach ($rawFields as $field) {
            [$name, $type] = array_pad(explode(':', $field), 2, 'string');
            $parsedFields[] = [
                'name' => trim($name),
                'type' => trim($type) ?: 'string',
            ];
        }

        // 1. Création du Modèle
        $modelPath = app_path("Models/{$modelName}.php");
        if (File::exists($modelPath) && ! $this->option('force')) {
            $this->error("Le modèle {$modelName}.php existe déjà ! Utilisez --force pour l'écraser.");
            return self::FAILURE;
        }

        File::put($modelPath, $this->buildModel($modelName, $parsedFields));
        $this->info("Modèle créé avec succès : app/Models/{$modelName}.php");

        // 2. Création de la Migration
        $tableName = Str::snake(Str::pluralStudly($modelName));
        $timestamp = date('Y_m_d_His');
        $migrationFile = "{$timestamp}_create_{$tableName}_table.php";
        $migrationPath = database_path("migrations/{$migrationFile}");

        File::put($migrationPath, $this->buildMigration($tableName, $parsedFields));
        $this->info("Migration créée avec succès : database/migrations/{$migrationFile}");

        return self::SUCCESS;
    }

    protected function buildModel(string $modelName, array $fields): string
    {
        $fillableLines = collect($fields)
            ->map(fn($f) => "        '{$f['name']}',")
            ->implode("\n");

        return <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class {$modelName} extends Model
{
    use HasFactory, SoftDeletes;

    protected \$dates = ['deleted_at'];

    protected \$fillable = [
{$fillableLines}
    ];
}

PHP;
    }

    protected function buildMigration(string $tableName, array $fields): string
    {
        $schemaColumns = collect($fields)->map(function ($f) {
            $nullable = in_array($f['name'], ['description', 'notes', 'comment']) ? '->nullable()' : '';
            return "            \$table->{$f['type']}('{$f['name']}'){$nullable};";
        })->implode("\n");

        return <<<PHP
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('{$tableName}', function (Blueprint \$table) {
            \$table->id();
{$schemaColumns}
            \$table->timestamps();
            \$table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('{$tableName}');
    }
};

PHP;
    }
}
