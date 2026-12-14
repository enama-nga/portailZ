<?php

namespace App\DataTables;

use App\Models\Data;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;

class DataDataTable extends BaseDataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('reference', fn($row) => $row->reference ?? '')
            ->editColumn('titre', fn($row) => $row->titre ?? '')
            ->editColumn('description', fn($row) => $row->description ?? '')
            ->editColumn('fichier_nom', fn($row) => $row->fichier_nom ?? '')
            ->editColumn('fichier_taille', fn($row) => $row->fichier_taille ?? '')
            ->editColumn('extension', fn($row) => $row->extension ?? '')
            ->editColumn('nombre_lignes', fn($row) => $row->nombre_lignes ?? '')
            ->editColumn('periode', fn($row) => $row->periode ?? '')
            ->editColumn('statut', fn($row) => $row->statut ?? '')
            ->editColumn('motif_rejet', fn($row) => $row->motif_rejet ?? '')
            ->editColumn('partenaire_id', fn($row) => $row->partenaire_id ?? '')
            ->editColumn('user_id', fn($row) => $row->user_id ?? '')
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

    public function query(Data $model): QueryBuilder
    {
        return $model->newQuery()
            ->select(['id', 'reference', 'titre', 'description', 'fichier_nom', 'fichier_taille', 'extension', 'nombre_lignes', 'periode', 'statut', 'motif_rejet', 'partenaire_id', 'user_id', 'created_at']);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('dataTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters($this->defaultParameters());
    }

    public function getColumns(): array
    {
        return [
            $this->makeActionColumn(),
            $this->makeColumn('reference', __('Reference'), ['sortable' => true]),
            $this->makeColumn('titre', __('Titre')),
            $this->makeColumn('description', __('Description')),
            $this->makeColumn('fichier_nom', __('Fichier Nom')),
            $this->makeColumn('fichier_taille', __('Fichier Taille')),
            $this->makeColumn('extension', __('Extension')),
            $this->makeColumn('nombre_lignes', __('Nombre Lignes')),
            $this->makeColumn('periode', __('Periode')),
            $this->makeColumn('statut', __('Statut')),
            $this->makeColumn('motif_rejet', __('Motif Rejet')),
            $this->makeColumn('partenaire_id', __('Partenaire Id')),
            $this->makeColumn('user_id', __('User Id')),
            $this->makeColumn('created_at', __('Created at'), ['searchable' => false]),
        ];
    }
}
