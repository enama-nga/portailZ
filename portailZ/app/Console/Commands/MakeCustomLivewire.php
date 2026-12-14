<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCustomLivewire extends Command
{
    protected $signature = 'make:custom-livewire 
                            {model : Le nom du modèle (ex: Environment)} 
                            {fields* : Les champs au format nom:type (ex: name:string description:string)}
                            {--force : Écraser le fichier s\'il existe déjà}';

    protected $description = 'Génère une classe composant Livewire Form avec gestion complète des erreurs et FormRequest';

    public function handle(): int
    {
        $modelName = Str::studly($this->argument('model'));
        $rawFields = $this->argument('fields');
        $formName = "{$modelName}Form";

        $filePath = app_path("Livewire/{$formName}.php");

        if (File::exists($filePath) && ! $this->option('force')) {
            $this->error("Le fichier {$formName}.php existe déjà ! Utilisez --force pour l'écraser.");
            return self::FAILURE;
        }

        File::ensureDirectoryExists(app_path('Livewire'));

        $parsedFields = collect($rawFields)->map(function ($field) {
            [$name, $type] = array_pad(explode(':', $field), 2, 'string');
            return [
                'name' => trim($name),
                'type' => trim($type) ?: 'string',
            ];
        })->all();

        $stub = $this->buildClass($modelName, $formName, $parsedFields);
        File::put($filePath, $stub);

        $this->info("Composant Livewire créé avec succès : app/Livewire/{$formName}.php");
        return self::SUCCESS;
    }

    protected function buildClass(string $modelName, string $formName, array $fields): string
    {
        $requestName = "{$modelName}Request";
        $kebabName = Str::kebab($modelName);
        $camelVar = Str::camel($modelName);
        $camelId = "{$camelVar}Id";

        // 1. Propriétés typées
        $properties = collect($fields)->map(function ($f, $index) {
            if ($f['type'] === 'boolean') {
                return "    public bool \${$f['name']} = true;";
            }
            if ($index === 0) {
                return "    public string \${$f['name']} = '';";
            }
            return "    public ?string \${$f['name']} = '';";
        })->implode("\n");

        // 2. Liste des champs pour $this->reset([...])
        $resetFields = collect(["'{$camelId}'", ...collect($fields)->map(fn ($f) => "'{$f['name']}'")])
            ->implode(', ');

        // 3. Assignations dans edit()
        $editAssignments = collect($fields)->map(function ($f) use ($camelVar) {
            if ($f['type'] === 'boolean') {
                return "            \$this->{$f['name']} = (bool) \${$camelVar}->{$f['name']};";
            }
            return "            \$this->{$f['name']} = \${$camelVar}->{$f['name']} ?? '';";
        })->implode("\n");

        return <<<PHP
<?php

namespace App\Livewire;

use App\Http\Requests\\{$requestName};
use App\Livewire\Concerns\WithToast;
use App\Models\\{$modelName};
use Exception;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class {$formName} extends Component
{
    use WithToast;

    public bool \$open = false;
    public ?int \${$camelId} = null;
{$properties}

    #[On('createRecord')]
    public function create(): void
    {
        \$this->resetValidation();
        \$this->reset([{$resetFields}]);
        \$this->dispatch('open-{$kebabName}-modal');
    }

    #[On('editRecord')]
    public function edit(int \$id): void
    {
        try {
            \$this->resetValidation();
            \$this->reset([{$resetFields}]);

            \${$camelVar} = {$modelName}::findOrFail(\$id);

            \$this->{$camelId} = \${$camelVar}->id;
{$editAssignments}

            \$this->dispatch('open-{$kebabName}-modal');
        } catch (ValidationException \$e) {
            throw \$e;
        } catch (Exception \$e) {
            \$this->toastError(__('Error unexpected'));
        }
    }

    #[On('deleteRecord')]
    public function delete(int \$id): void
    {
        try {
            \${$camelVar} = {$modelName}::findOrFail(\$id);
            \${$camelVar}->delete();

            \$this->toastSuccess(__('{$modelName} deleted successfully.'));
            \$this->dispatch('refresh-table');
        } catch (Exception \$e) {
            \$this->toastError(__('Error unexpected'));
        }
    }

    public function save(): void
    {
        try {
            \$validated = \$this->validate();

            if (\$this->{$camelId}) {
                {$modelName}::findOrFail(\$this->{$camelId})->update(\$validated);
                \$this->toastSuccess(__('{$modelName} updated successfully.'));
            } else {
                {$modelName}::create(\$validated);
                \$this->toastSuccess(__('{$modelName} created successfully.'));
            }

            \$this->close();
            \$this->dispatch('refresh-table');
        } catch (ValidationException \$e) {
            throw \$e;
        } catch (Exception \$e) {
            \$this->toastError(__('Error unexpected'));
        }
    }

    public function close(): void
    {
        \$this->dispatch('close-{$kebabName}-modal');
        \$this->resetValidation();
        \$this->reset([{$resetFields}]);
    }

    public function render()
    {
        return view('livewire.{$kebabName}-form');
    }

    protected function rules(): array
    {
        return (new {$requestName})->rules(\$this->{$camelId});
    }

    protected function messages(): array
    {
        return (new {$requestName})->messages();
    }

    protected function validationAttributes(): array
    {
        return (new {$requestName})->attributes();
    }
}

PHP;
    }
}
