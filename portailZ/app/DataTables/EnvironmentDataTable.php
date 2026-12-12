<?php

namespace App\DataTables;

use App\Models\Environment;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;

class EnvironmentDataTable extends BaseDataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('name', fn($row) => $row->name)
            ->editColumn('description', fn($row) => $row->description ?? '')
            ->editColumn('created_at', fn($row) => $row->created_at?->format('d/m/Y H:i') ?? '')
            ->addColumn('action', function ($row) {
                return $this->actionButtons(
                    $this->editButton($row->id, 'editRecord'),
                    $this->deleteButton($row->id, 'deleteRecord'),

                );
            })
            ->rawColumns(['action'])
            ->setRowId('id');
    }

    public function query(Environment $model): QueryBuilder
    {
        return $model->newQuery()
            ->select(['id', 'name', 'description', 'created_at']);
    }

    /*public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('environmensTable')
            ->columns($this->getColumns())
            ->ajax([
                'url' => secure_url(route('environments.index', [], false)),
                'type' => 'GET',
            ])
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters($this->defaultParameters());
    }*/

    public function html(): HtmlBuilder
    {
         return $this->builder()
        ->setTableId('environmensTable')
        ->columns($this->getColumns())
        ->minifiedAjax()
        ->orderBy(1)
        ->parameters($this->defaultParameters());
    }

    public function getColumns(): array
    {
        return [
            $this->makeActionColumn(),
            $this->makeColumn('name', __('Name'), ['sortable' => true]),
            $this->makeColumn('description', __('Description')),
            $this->makeColumn('created_at', __('Created at'), ['searchable' => false]),
        ];
    }
}
