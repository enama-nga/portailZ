<?php

namespace App\DataTables;

use App\Models\Partenaire;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;

class PartenaireDataTable extends BaseDataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('nom', fn($row) => $row->nom ?? '')
            ->editColumn('description', fn($row) => $row->description ?? '')
            ->editColumn('secteur', fn($row) => $row->secteur ?? '')
            ->editColumn('status', fn($row) => $row->status ?? '')
            ->editColumn('pointsfocaux', fn($row) => $row->pointsfocaux ?? '')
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

    public function query(Partenaire $model): QueryBuilder
    {
        return $model->newQuery()
            ->select(['id', 'nom', 'description', 'secteur', 'status', 'pointsfocaux', 'created_at']);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('partenairesTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters($this->defaultParameters());
    }

    public function getColumns(): array
    {
        return [
            $this->makeActionColumn(),
            $this->makeColumn('nom', __('Nom'), ['sortable' => true]),
            $this->makeColumn('description', __('Description')),
            $this->makeColumn('secteur', __('Secteur')),
            $this->makeColumn('status', __('Status')),
            $this->makeColumn('pointsfocaux', __('Pointsfocaux')),
            $this->makeColumn('created_at', __('Created at'), ['searchable' => false]),
        ];
    }
}
