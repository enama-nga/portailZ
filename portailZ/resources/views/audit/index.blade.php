@extends('layouts.app')

@section('title', __('audit.title'))

@section('content')
    <div x-data="{
        detailModal: false,
        selectedLog: null,
        openDetails(log) {
            this.selectedLog = log;
            this.detailModal = true;
        }
    }" @keydown.escape.window="detailModal = false" class="space-y-6">

        <div class="bg-white border border-gray-200 rounded-xl shadow-2xs p-6 dark:bg-neutral-800 dark:border-neutral-700">
            {{-- En-tête + Filtres --}}
            <div class="pb-5 mb-5 border-b border-gray-200 dark:border-neutral-700 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-gray-800 dark:text-white">
                        {{ __('audit.title') }}
                    </h1>
                    <p class="text-sm text-gray-500 dark:text-neutral-400 mt-1">
                        {{ __('audit.subtitle') }}
                    </p>
                </div>

                {{-- Formulaire de filtre --}}
                <form method="GET" action="{{ route('audit.index') }}" class="flex flex-wrap items-center gap-2.5">
                    <select name="action" onchange="this.form.submit()"
                        class="py-2 px-3 border border-gray-300 rounded-lg text-sm bg-white text-gray-800 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-200">
                        <option value="">-- {{ __('audit.columns.action') }} --</option>
                        @foreach (['created', 'updated', 'deleted', 'downloaded', 'login'] as $act)
                            <option value="{{ $act }}" @selected(request('action') === $act)>
                                {{ __('audit.actions.' . $act) }}
                            </option>
                        @endforeach
                    </select>

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="{{ __('audit.columns.details') }}..."
                        class="py-2 px-3 border border-gray-300 rounded-lg text-sm bg-white text-gray-800 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 dark:bg-neutral-900 dark:border-neutral-600 dark:text-neutral-200">

                    <button type="submit"
                        class="py-2 px-4 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 transition-colors cursor-pointer">
                        <x-fas-search class="size-3.5" />
                    </button>
                </form>
            </div>

            {{-- Tableau des logs --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-neutral-900/60">
                        <tr>
                            <th class="px-4 py-3 text-start text-xs font-semibold uppercase text-gray-500">{{ __('audit.columns.date') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-semibold uppercase text-gray-500">{{ __('audit.columns.user') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-semibold uppercase text-gray-500">{{ __('audit.columns.action') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-semibold uppercase text-gray-500">{{ __('audit.columns.target') }}</th>
                            <th class="px-4 py-3 text-start text-xs font-semibold uppercase text-gray-500">{{ __('audit.columns.ip') }}</th>
                            <th class="px-4 py-3 text-end text-xs font-semibold uppercase text-gray-500">{{ __('audit.columns.details') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                        @forelse ($logs as $log)
                            @php
                                $badgeClass = match ($log->action) {
                                    'created' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                                    'updated' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                                    'deleted' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
                                    'downloaded' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300',
                                    default => 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-neutral-300',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/40">
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-600 dark:text-neutral-300">
                                    {{ $log->created_at?->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900 dark:text-white">
                                    {{ $log->user?->name ?? __('audit.system') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $badgeClass }}">
                                        {{ __('audit.actions.' . $log->action) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700 dark:text-neutral-300">
                                    {{ $log->description ?? '—' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap font-mono text-xs text-gray-500">
                                    {{ $log->ip_address ?? '—' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-end">
                                    @if ($log->old_values || $log->new_values)
                                        <button type="button"
                                            @click='openDetails(@json(["old" => $log->old_values, "new" => $log->new_values, "desc" => $log->description]))'
                                            class="py-1 px-2.5 inline-flex items-center gap-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-300 cursor-pointer">
                                            <x-fas-eye class="size-3" />
                                            {{ __('audit.view_changes') }}
                                        </button>
                                    @else
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">
                                    —
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $logs->links() }}
            </div>
        </div>

        {{-- Modale d'inspection des changements --}}
        <div x-show="detailModal" x-transition.opacity class="fixed inset-0 z-50 bg-gray-900/60 backdrop-blur-xs" style="display: none;"></div>
        <div x-show="detailModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" style="display: none;">
            <div @click.away="detailModal = false"
                class="w-full max-w-2xl bg-white border border-gray-200 rounded-2xl shadow-xl dark:bg-neutral-800 dark:border-neutral-700 overflow-hidden">
                <div class="flex justify-between items-center py-4 px-6 bg-emerald-700 text-white">
                    <h3 class="text-base font-bold" x-text="selectedLog?.desc || '{{ __('audit.view_changes') }}'"></h3>
                    <button type="button" @click="detailModal = false" class="text-white/80 hover:text-white cursor-pointer">✕</button>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <p class="font-bold text-rose-700 dark:text-rose-400 mb-1.5">{{ __('audit.old_values') }}</p>
                        <pre class="p-3 rounded-lg bg-gray-50 dark:bg-neutral-900 border border-gray-200 dark:border-neutral-700 overflow-x-auto text-gray-800 dark:text-neutral-200"
                            x-text="selectedLog?.old ? JSON.stringify(selectedLog.old, null, 2) : '—'"></pre>
                    </div>
                    <div>
                        <p class="font-bold text-emerald-700 dark:text-emerald-400 mb-1.5">{{ __('audit.new_values') }}</p>
                        <pre class="p-3 rounded-lg bg-gray-50 dark:bg-neutral-900 border border-gray-200 dark:border-neutral-700 overflow-x-auto text-gray-800 dark:text-neutral-200"
                            x-text="selectedLog?.new ? JSON.stringify(selectedLog.new, null, 2) : '—'"></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
