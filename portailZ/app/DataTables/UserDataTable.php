<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;

class UserDataTable extends BaseDataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('name', fn($row) => $row->name ?? '')
            ->editColumn('email', fn($row) => $row->email ?? '')
            ->editColumn('partenaire', fn($row) => $row->partenaireName->nom ?? '')
            ->editColumn('active', fn($row) => $row->active ?? '')
            ->editColumn('role', fn($row) => $row->roleName->nom ?? '')
            ->editColumn('lang', fn($row) => match ((int) $row->lang?? 1) {
                1 => 'Fr',
                2 => 'ENG',
                default => '',
            })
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

    public function query(User $model): QueryBuilder
    {
        return $model->newQuery()
            ->select(['id', 'name', 'email', 'partenaire', 'active', 'role', 'lang', 'created_at']);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('usersTable')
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
            $this->makeColumn('email', __('Email')),
            $this->makeColumn('partenaire', __('Partenaire')),
            $this->makeColumn('active', __('Active')),
            $this->makeColumn('role', __('Role')),
            $this->makeColumn('lang', __('Lang')),
            $this->makeColumn('created_at', __('Created at'), ['searchable' => false]),
        ];
    }
}
