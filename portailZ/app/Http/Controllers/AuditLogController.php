<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(Auth::user()?->hasRole(['admin']), 403);

        $perPage = in_array((int) $request->input('per_page'), [15, 25, 50, 100])
            ? (int) $request->input('per_page')
            : 15;

        $logs = $this->filteredQuery($request)
            ->paginate($perPage)
            ->withQueryString();

        return view('audit.index', compact('logs', 'perPage'));
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless(Auth::user()?->hasRole(['admin']), 403);

        $logs = $this->filteredQuery($request)->get();
        $filename = 'audit_logs_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($logs) {
            $handle = fopen('php://output', 'w');

            // Ajout du BOM UTF-8 pour Excel (évite les problèmes d'accents)
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // En-têtes CSV
            fputcsv($handle, [
                __('audit.columns.date'),
                __('audit.columns.user'),
                __('audit.columns.action'),
                __('audit.columns.target'),
                __('audit.columns.ip'),
                __('audit.old_values'),
                __('audit.new_values'),
            ], ';');

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->created_at?->format('d/m/Y H:i:s'),
                    $log->user?->name ?? __('audit.system'),
                    __('audit.actions.' . $log->action),
                    $log->description ?? '',
                    $log->ip_address ?? '',
                    $log->old_values ? json_encode($log->old_values, JSON_UNESCAPED_UNICODE) : '',
                    $log->new_values ? json_encode($log->new_values, JSON_UNESCAPED_UNICODE) : '',
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = AuditLog::with('user')->latest();

        if ($request->filled('action')) {
            $query->where('action', $request->string('action'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date('date_to'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        return $query;
    }
}
