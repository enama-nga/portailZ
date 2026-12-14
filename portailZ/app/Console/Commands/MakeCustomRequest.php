<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCustomRequest extends Command
{
    protected $signature = 'make:custom-request 
                            {model : Le nom du modèle (ex: Environment)} 
                            {fields* : Les champs au format nom:type (ex: name:string description:string)}
                            {--force : Écraser le fichier s\'il existe déjà}';

    protected $description = 'Génère une classe FormRequest avec rules(), attributes() et messages()';

    public function handle(): int
    {
        $modelName = Str::studly($this->argument('model'));
        $rawFields = $this->argument('fields');
        $requestName = "{$modelName}Request";

        $filePath = app_path("Http/Requests/{$requestName}.php");

        if (File::exists($filePath) && ! $this->option('force')) {
            $this->error("Le fichier {$requestName}.php existe déjà ! Utilisez --force pour l'écraser.");
            return self::FAILURE;
        }

        File::ensureDirectoryExists(app_path('Http/Requests'));

        $parsedFields = collect($rawFields)->map(function ($field) {
            [$name, $type] = array_pad(explode(':', $field), 2, 'string');
            return [
                'name' => trim($name),
                'type' => trim($type) ?: 'string',
            ];
        })->all();

        $stub = $this->buildClass($modelName, $requestName, $parsedFields);
        File::put($filePath, $stub);

        $this->info("FormRequest créée avec succès : app/Http/Requests/{$requestName}.php");
        return self::SUCCESS;
    }

    protected function buildClass(string $modelName, string $requestName, array $fields): string
    {
        $tableName = Str::snake(Str::pluralStudly($modelName));
        $paramName = Str::camel($modelName);
        $modelLower = Str::lower(Str::headline($modelName));
        $idVar = "\${$paramName}Id";

        // 1. Génération de rules()
        $rulesLines = collect($fields)->map(function ($f, $index) use ($tableName) {
            $name = $f['name'];
            $type = $f['type'];

            if ($type === 'boolean') {
                return <<<PHP
            '{$name}' => [
                'boolean',
            ],
PHP;
            }

            if ($index === 0) {
                return <<<PHP
            '{$name}' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('{$tableName}', '{$name}')->ignore(\$id),
            ],
PHP;
            }

            $nullable = in_array($name, ['description', 'notes', 'comment', 'pointsfocaux']) ? 'nullable' : 'required';
            $max = in_array($type, ['text']) ? 'max:2000' : 'max:1000';
            $ruleType = in_array($type, ['integer', 'bigInteger']) ? 'integer' : 'string';

            return <<<PHP
            '{$name}' => [
                '{$nullable}',
                '{$ruleType}',
                '{$max}',
            ],
PHP;
        })->implode("\n");

        // 2. Génération de attributes()
        $attributesLines = collect($fields)->map(function ($f) {
            $name = $f['name'];
            $label = Str::lower(Str::headline($name));
            return "            '{$name}' => __('{$label}'),";
        })->implode("\n");

        // 3. Génération de messages()
        $messagesLines = collect($fields)->map(function ($f, $index) use ($modelLower) {
            $name = $f['name'];
            $type = $f['type'];
            $label = Str::lower(Str::headline($name));

            if ($type === 'boolean') {
                return "            '{$name}.boolean' => __('The {$label} field must be true or false.'),";
            }

            if ($index === 0) {
                return <<<PHP
            '{$name}.required' => __('The {$modelLower} {$label} is required.'),
            '{$name}.min' => __('The {$modelLower} {$label} must be at least :min characters.'),
            '{$name}.unique' => __('This {$modelLower} {$label} already exists.'),
PHP;
            }

            $lines = [];
            if (! in_array($name, ['description', 'notes', 'comment', 'pointsfocaux'])) {
                $lines[] = "            '{$name}.required' => __('The {$label} is required.'),";
            }
            $lines[] = "            '{$name}.max' => __('The {$label} may not be greater than :max characters.'),";

            return implode("\n", $lines);
        })->implode("\n");

        return <<<PHP
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class {$requestName} extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(?int {$idVar} = null): array
    {
        // Récupère l'ID depuis le paramètre de route (contrôleur) ou depuis l'argument passé (Livewire)
        \$id = {$idVar} ?? \$this->route('{$paramName}')?->id ?? \$this->route('{$paramName}');

        return [
{$rulesLines}
        ];
    }

    public function attributes(): array
    {
        return [
{$attributesLines}
        ];
    }

    public function messages(): array
    {
        return [
{$messagesLines}
        ];
    }
}

PHP;
    }
}
