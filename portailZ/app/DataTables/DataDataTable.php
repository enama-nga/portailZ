<?php

namespace App\DataTables;

use App\Models\Data;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use App\Enums\DataStatus;
use Illuminate\Support\Facades\Auth;

class DataDataTable extends BaseDataTable
{
    public bool $onlyPublished = false;

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('reference', fn($row) => $row->reference ?? '')
            ->editColumn('titre', fn($row) => $row->titre ?? '')
            ->editColumn('fichier_nom', fn($row) => $row->fichier_nom ?? '')
            ->editColumn('periode', fn($row) => $row->periode ?? '')
            ->editColumn('statut', function ($row) {
                $status = $row->statut instanceof \App\Enums\DataStatus
                    ? $row->statut
                    : \App\Enums\DataStatus::tryFrom($row->statut);

                return $status
                    ? "<span class=\"px-2.5 py-0.5 text-xs font-semibold rounded-full {$status->badgeColor()}\">{$status->label()}</span>"
                    : '';
            })
            ->editColumn('motif_rejet', fn($row) => $row->motif_rejet ?? '')
            ->editColumn('partenaire_id', fn($row) => $row->partenaireName->nom ?? '')
            ->editColumn('user_id', fn($row) => $row->userName->name ?? '')
            ->editColumn('created_at', fn($row) => $row->created_at?->format('d/m/Y H:i') ?? '')
            ->addColumn('action', function ($row) {
                $url = route('data.show', $row->id);
                $label = e(__('Voir'));
                $icon = svg('fas-eye', 'w-3.5 h-3.5 inline-block')->toHtml();

                return <<<HTML
                            <a href="{$url}"
                            class="py-1.5 px-3 inline-flex items-center gap-1.5 text-xs font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800! hover:text-white! shadow-2xs transition-colors"
                            title="{$label}">
                                {$icon} {$label}
                            </a>
                        HTML;
            })
            ->rawColumns(['action', 'statut'])
            ->setRowId('id');
    }


    public function query(Data $model): QueryBuilder
    {
        $user = Auth::user();
        $query = $model->newQuery()
            ->select(['id', 'reference', 'titre', 'fichier_nom', 'periode', 'statut', 'motif_rejet', 'partenaire_id', 'user_id', 'created_at']);

        // Mode Page d'Accueil (Home) : uniquement tous les fichiers publiés
        if ($this->onlyPublished) {
            return $query->where('statut', DataStatus::PUBLIE->value);
        }

        if ($user->hasRole('admin')) {
            // L'administrateur voit tous les dépôts sans restriction
            return $query;
        }

        if ($user->hasRole('manager')) {
            // Le manager voit les dépôts créés par les utilisateurs ayant le même partenaire que lui
            return $query->where('partenaire_id', $user->partenaire);
        }

        // Le simple utilisateur ne voit que ses propres dépôts
        return $query->where('user_id', $user->id);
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
            $this->makeColumn('fichier_nom', __('Fichier Nom')),
            $this->makeColumn('periode', __('Periode')),
            $this->makeColumn('statut', __('Statut')),
            $this->makeColumn('motif_rejet', __('Motif Rejet')),
            $this->makeColumn('partenaire_id', __('Partenaire Id')),
            $this->makeColumn('user_id', __('User Id')),
            $this->makeColumn('created_at', __('Created at'), ['searchable' => false]),
        ];
    }
}
