<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeCustomDataTable extends Command
{
    protected $signature = 'make:custom-datatable 
                            {model : Le nom du modèle (ex: Environment)} 
                            {columns* : Les colonnes du modèle (ex: name description)}
                            {--force : Écraser le fichier s\'il existe déjà}';

    protected $description = 'Génère une classe DataTable héritant de BaseDataTable';

    public function handle(): int
    {
        $modelName = Str::studly($this->argument('model'));
        $columns = $this->argument('columns');

        $className = "{$modelName}DataTable";
        $tableId = Str::camel(Str::plural($modelName)) . 'Table';
        $directory = app_path('DataTables');
        $filePath = "{$directory}/{$className}.php";

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        if (File::exists($filePath) && ! $this->option('force')) {
            $this->error("Le fichier {$className}.php existe déjà ! Utilisez --force pour l'écraser.");
            return self::FAILURE;
        }

        $stub = $this->buildClass($modelName, $className, $tableId, $columns);
        File::put($filePath, $stub);

        $this->info("DataTable créé avec succès : app/DataTables/{$className}.php");
        return self::SUCCESS;
    }

    protected function buildClass(string $modelName, string $className, string $tableId, array $columns): string
    {
        // 1. Génération des ->editColumn(...)
        $editColumns = collect($columns)->map(function ($col) {
            return "            ->editColumn('{$col}', fn(\$row) => \$row->{$col} ?? '')";
        })->implode("\n");

        // 2. Génération du tableau select(['id', ..., 'created_at'])
        $selectFields = collect(['id', ...$columns, 'created_at'])
            ->unique()
            ->map(fn($col) => "'{$col}'")
            ->implode(', ');

        // 3. Génération des $this->makeColumn(...)
        $htmlColumns = collect($columns)->map(function ($col, $index) {
            $title = Str::headline($col);
            $options = $index === 0 ? ", ['sortable' => true]" : '';
            return "            \$this->makeColumn('{$col}', __('{$title}'){$options}),";
        })->implode("\n");

        return <<<PHP
<?php

namespace App\DataTables;

use App\Models\\{$modelName};
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;

class {$className} extends BaseDataTable
{
    public function dataTable(QueryBuilder \$query): EloquentDataTable
    {
        return (new EloquentDataTable(\$query))
{$editColumns}
            ->editColumn('created_at', fn(\$row) => \$row->created_at?->format('d/m/Y H:i') ?? '')
            ->addColumn('action', function (\$row) {
                return \$this->actionButtons(
                    \$this->editButton(\$row->id, 'editRecord'),
                    \$this->deleteButton(\$row->id, 'deleteRecord'),
                );
            })
            ->rawColumns(['action'])
            ->setRowId('id');
    }

    public function query({$modelName} \$model): QueryBuilder
    {
        return \$model->newQuery()
            ->select([{$selectFields}]);
    }

    public function html(): HtmlBuilder
    {
        return \$this->builder()
            ->setTableId('{$tableId}')
            ->columns(\$this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters(\$this->defaultParameters());
    }

    public function getColumns(): array
    {
        return [
            \$this->makeActionColumn(),
{$htmlColumns}
            \$this->makeColumn('created_at', __('Created at'), ['searchable' => false]),
        ];
    }
}

PHP;
    }
}
