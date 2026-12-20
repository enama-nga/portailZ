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
            ->editColumn('titre', function (Data $data) {
                $html = '<div class="font-medium text-gray-900 dark:text-white">' . e($data->titre) . '</div>';
                $keyword = trim((string) $this->request()->input('adv_keyword', ''));

                if ($keyword !== '' && $data->contenu_indexe && mb_stripos($data->contenu_indexe, $keyword) !== false) {
                    $pos = mb_stripos($data->contenu_indexe, $keyword);
                    $start = max(0, $pos - 40);
                    $snippet = mb_substr($data->contenu_indexe, $start, 110);
                    $badge = e(__('data.filter.match_in_content_badge'));

                    $html .= '<div class="mt-1 text-xs text-emerald-700 dark:text-emerald-400">'
                        . '<span class="inline-block px-1.5 py-0.5 me-1 rounded bg-emerald-50 dark:bg-emerald-900/40 font-semibold">' . $badge . '</span>'
                        . '<span class="text-gray-500 italic">...' . e($snippet) . '...</span>'
                        . '</div>';
                }

                return $html;
            })
            ->rawColumns(['action', 'statut', 'titre'])
            ->setRowId('id');
    }


        public function query(Data $model): QueryBuilder
    {
        $user = Auth::user();
        $req = $this->request();

        // Vérifie la propriété PHP OU le paramètre envoyé par la requête AJAX
        $isPublishedOnly = $this->onlyPublished || $req->boolean('only_published');

        $query = $model->newQuery()
            ->select([
                'id', 'reference', 'titre', 'fichier_nom', 'extension',
                'periode', 'statut', 'motif_rejet', 'partenaire_id',
                'user_id', 'contenu_indexe', 'validated_at', 'created_at'
            ]);

        // 1. Restrictions par rôle / mode publié
        if ($isPublishedOnly) {
            $query->where('statut', DataStatus::PUBLIE->value);
        } elseif ($user && $user->hasRole('manager')) {
            $query->where('partenaire_id', $user->partenaire);
        } elseif ($user && ! $user->hasRole('admin')) {
            $query->where('user_id', $user->id);
        }

        // 2. Filtre mot-clé (Métadonnées + Contenu interne des fichiers)
        if ($req->filled('adv_keyword')) {
            $kw = trim((string) $req->input('adv_keyword'));
            $includeContent = $req->boolean('adv_in_content', true);

            $query->where(function ($q) use ($kw, $includeContent) {
                $q->where('reference', 'like', "%{$kw}%")
                  ->orWhere('titre', 'like', "%{$kw}%")
                  ->orWhere('description', 'like', "%{$kw}%")
                  ->orWhere('fichier_nom', 'like', "%{$kw}%");

                if ($includeContent) {
                    $q->orWhere('contenu_indexe', 'like', "%{$kw}%");
                }
            });
        }

        // 3. Filtres multicritères
        if (! $isPublishedOnly && $req->filled('adv_statut')) {
            $query->where('statut', $req->input('adv_statut'));
        }

        if ($req->filled('adv_partenaire')) {
            $query->where('partenaire_id', $req->input('adv_partenaire'));
        }

        if ($req->filled('adv_extension')) {
            $query->where('extension', strtolower((string) $req->input('adv_extension')));
        }

        if ($req->filled('adv_periode')) {
            $query->where('periode', 'like', '%' . $req->input('adv_periode') . '%');
        }

        if ($req->filled('adv_date_from')) {
            $query->whereDate('created_at', '>=', $req->input('adv_date_from'));
        }

        if ($req->filled('adv_date_to')) {
            $query->whereDate('created_at', '<=', $req->input('adv_date_to'));
        }

        return $isPublishedOnly
            ? $query->orderByDesc('validated_at')->latest()
            : $query->latest();
    }

    public function html(): HtmlBuilder
    {
        $parameters = array_merge($this->defaultParameters(), [
            'layout' => [
                'topStart' => null,                      // Retire le sélecteur en haut à gauche
                'topEnd' => null,                        // Retire la recherche native en haut à droite
                'bottomStart' => ['pageLength', 'info'], // Place le sélecteur et les infos en bas à gauche
                'bottomEnd' => 'paging',                 // Place la pagination en bas à droite
            ],
        ]);

        return $this->builder()
            ->setTableId('dataTable')
            ->columns($this->getColumns())
            ->minifiedAjax('', null, [
                'only_published' => $this->onlyPublished ? '1' : '0',
                'adv_keyword'    => '$("#adv-keyword").val()',
                'adv_in_content' => '$("#adv-in-content").is(":checked") ? 1 : 0',
                'adv_statut'     => '$("#adv-statut").val()',
                'adv_partenaire' => '$("#adv-partenaire").val()',
                'adv_extension'  => '$("#adv-extension").val()',
                'adv_periode'    => '$("#adv-periode").val()',
                'adv_date_from'  => '$("#adv-date-from").val()',
                'adv_date_to'    => '$("#adv-date-to").val()',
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
