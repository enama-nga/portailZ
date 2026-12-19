<?php

namespace App\DataTables;

use App\Models\Data;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use App\Enums\DataStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DataDataTable extends BaseDataTable
{
    public bool $onlyPublished = false;

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('reference', fn($row) => $row->reference ?? '')
            ->editColumn('titre', function ($row) {
                $titre = $row->titre ?? '';
                return '<span title="' . e($titre) . '">' . e(Str::limit($titre, 25, '...')) . '</span>';
            })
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
            ->rawColumns(['action', 'statut', 'titre'])
            ->setRowId('id');
    }


    public function query(Data $model): QueryBuilder
    {
        $user = Auth::user();
        $query = $model->newQuery()
            ->select([
                'id',
                'reference',
                'titre',
                'fichier_nom',
                'periode',
                'statut',
                'motif_rejet',
                'partenaire_id',
                'user_id',
                'created_at'
            ]);

        if ($this->onlyPublished) {
            return $query->where('statut', DataStatus::PUBLIE->value)
                ->orderByDesc('validated_at')
                ->latest();
        }

        // Applique le filtre uniquement lors des appels AJAX et si un statut précis est choisi
        if ($this->request()->ajax() && $this->request()->filled('statut')) {
            $statut = trim((string) $this->request()->input('statut'));

            if (!in_array(strtolower($statut), ['', 'all', 'tous', 'tout', 'null', 'undefined', '*'])) {
                $query->where('statut', $statut);
            }
        }

        if ($user->hasRole('admin')) {
            return $query->latest();
        }

        if ($user->hasRole('manager')) {
            // Vérifiez si c'est $user->partenaire_id ou $user->partenaire
            return $query->where('partenaire_id', $user->partenaire_id ?? $user->partenaire)->latest();
        }

        return $query->where('user_id', $user->id)->latest();
    }


    public function html(): HtmlBuilder
    {
        $parameters = $this->defaultParameters();

        if (! $this->onlyPublished) {
            $optionsHtml = '<option value="">' . e(__('data.index.all_statuses')) . '</option>';
            foreach (DataStatus::cases() as $statusCase) {
                $optionsHtml .= '<option value="' . e($statusCase->value) . '">' . e($statusCase->label()) . '</option>';
            }

            $selectHtml = '<select id="dt-filter-statut" class="ms-2 py-1.5 px-3 border border-gray-300 rounded-lg text-sm bg-white text-gray-800 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-200">' . $optionsHtml . '</select>';

            $parameters['initComplete'] = 'function () {
                const api = this.api();
                const filterContainer = $("#dataTable_filter, .dt-search").first();
                const select = $(' . json_encode($selectHtml) . ');
                if (filterContainer.length) {
                    filterContainer.append(select);
                }
                select.on("change", function () {
                    api.draw();
                });
            }';
        }

        return $this->builder()
            ->setTableId('dataTable')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'statut' => '$("#dt-filter-statut").val()',
            ])
            ->orderBy(1)
            ->parameters($parameters);
    }



    /* public function query(Data $model): QueryBuilder
    {
        $user = Auth::user();
        $query = $model->newQuery()
            ->select(['id', 'reference', 'titre', 'fichier_nom', 'periode', 'statut', 'motif_rejet', 'partenaire_id', 'user_id', 'created_at']);

        if ($this->onlyPublished) {
            return $query->where('statut', DataStatus::PUBLIE->value)->orderByDesc('validated_at')->latest();
        }

        if ($user->hasRole('admin')) {
            // L'administrateur voit tous les dépôts sans restriction
            return $query->latest();;
        }

        if ($user->hasRole('manager')) {
            return $query->where('partenaire_id', $user->partenaire)->latest();;
        }

        // Le simple utilisateur ne voit que ses propres dépôts
        return $query->where('user_id', $user->id)->latest();;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('dataTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters($this->defaultParameters());
    } */

    public function getColumns(): array
    {
        return [
            $this->makeActionColumn(),
            $this->makeColumn('reference', __('data.columns.reference'), ['sortable' => true]),
            $this->makeColumn('titre', __('data.columns.titre')),
            $this->makeColumn('fichier_nom', __('data.columns.fichier_nom')),
            $this->makeColumn('periode', __('data.columns.periode')),
            $this->makeColumn('statut', __('data.columns.statut')),
            //$this->makeColumn('motif_rejet', __('data.columns.motif_rejet')),
            $this->makeColumn('partenaire_id', __('data.columns.partenaire_id')),
            $this->makeColumn('user_id', __('data.columns.user_id')),
            $this->makeColumn('created_at', __('data.columns.created_at'), ['searchable' => false]),
        ];
    }
}
