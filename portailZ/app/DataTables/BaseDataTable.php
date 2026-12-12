<?php
namespace App\DataTables;

use Illuminate\Support\Str;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

abstract class BaseDataTable extends DataTable
{
    // Base class for data tables
    protected string $tdClass = '';
    protected string $trClass = '';

    protected function defaultParameters(): array
    {
        return [
            'processing' => true,
            'serverSide' => true,
            'pageLength' => 25,
            'lengthMenu' => [[10, 25, 50, 100], [10, 25, 50, 100]],
            'language' => [
                'info' => __('Showing _START_ to _END_ of _TOTAL_ entries'),
                'infoEmpty' => __('Showing 0 to 0 of 0 entries'),
                'infoFiltered' => __('(filtered from _MAX_ total entries)'),
                'lengthMenu' => __('Show _MENU_ entries'),
                'zeroRecords' => __('No matching records found'),
                'processing' => __('Processing...'),
                'paginate' => [
                    'first' => __('First'),
                    'last' => __('Last'),
                    'next' => __('Next'),
                    'previous' => __('Previous'),
                ],
            ],
            'createdRow' => 'function(row, data, dataIndex) {
                $(row).addClass("' . $this->trClass . '");
            }',
        ];
    }

    protected function makeColumn(string $data, string $title, array $options = []): Column
    {
        $column = Column::make($data)
            ->title($title)
            ->addClass($this->tdClass);
        foreach ($options as $method => $value) {
            $column = $column->$method($value);
        }

        return $column;
    }

    protected function makeActionColumn(): Column
    {
        return Column::computed('action')
            ->title(__('Action'))
            ->exportable(false)
            ->printable(false)
            ->orderable(false)
            ->searchable(false)
            ->width(20)
            ->addClass('withespace-nowrap');
    }

    protected function auditButton(int $id, string $jsFunction = 'auditRecord'): string
    {
        $label = e(__('Audit'));
        $icon = svg('fas-history', 'w-4 h-4 d-inline-block')->toHtml();

        return <<<HTML
        <button type="button" 
                class="btn btn-sm btn-info" 
                onclick="{$jsFunction}({$id})" 
                title="{$label}">
            {$icon} {$label}
        </button>
    HTML;
    }

    protected function editButton(int $id, string $jsFunction = 'auditRecord'): string
    {
        $label = e(__('Edit'));
        $icon = svg('fas-edit', 'w-4 h-4 d-inline-block')->toHtml();

        return <<<HTML
        <button type="button" 
                class="btn btn-sm btn-info" 
                onclick="{$jsFunction}({$id})" 
                title="{$label}">
            {$icon} {$label}
        </button>
    HTML;
    }

    protected function viewButton(int $id, string $jsFunction = 'auditRecord'): string
    {
        $label = e(__('View'));
        $icon = svg('fas-eye', 'w-4 h-4 d-inline-block')->toHtml();

        return <<<HTML
        <button type="button" 
                class="btn btn-sm btn-info" 
                onclick="{$jsFunction}({$id})" 
                title="{$label}">
            {$icon} {$label}
        </button>
    HTML;
    }

    protected function deleteButton(int $id, string $jsFunction = 'auditRecord'): string
    {
        $label = e(__('Delete'));
        $icon = svg('fas-trash', 'w-4 h-4 d-inline-block')->toHtml();

        return <<<HTML
        <button type="button" 
                class="btn btn-sm btn-info" 
                onclick="{$jsFunction}({$id})" 
                title="{$label}">
            {$icon} {$label}
        </button>
    HTML;
    }

    protected function actionButtons(string ...$buttons): string
    {
        $html = '<div class="btn-group-wrapper">' . implode('', $buttons) . '</div>';
        return $html;
    }

    protected function tooltipColumn(mixed $value, int $limit = 60): string
    {
        if (empty($value)) {
            return '';
        }
        $short = Str::limit($value, $limit);
        if (strlen($value) <= $limit) {
            return e($short);
        }

        $full = e($value);
        $truncated = e($short);
        return <<<HTML
        <div class="text-truncate" style="max-width: 200px;">
            <span data-bs-toggle="tooltip" data-bs-placement="top" title="{$full}">
                {$truncated}
            </span>
        </div>
        <div class="tooltip-container" style="display: none;">{$full}</div>
    HTML;
    }
}
