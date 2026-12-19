@extends('layouts.app')

@section('title', __('dashboard.title'))

@section('content')
    <div class="space-y-6">

        {{-- En-tête du Dashboard --}}
        <div
            class="bg-white border border-gray-200 rounded-xl shadow-2xs p-6 dark:bg-neutral-800 dark:border-neutral-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">
                    {{ __('dashboard.title') }}
                </h1>
                <p class="text-sm text-gray-500 dark:text-neutral-400 mt-1">
                    {{ __('dashboard.subtitle') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (Route::has('data.create'))
                    <a href="{{ route('data.create') }}"
                        class="py-2 px-4 inline-flex items-center gap-2 text-sm font-semibold rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 shadow-2xs transition-colors">
                        <x-fas-plus class="size-3.5" />
                        {{ __('dashboard.new_deposit') }}
                    </a>
                @endif
            </div>
        </div>

        {{-- Grille des KPIs principaux --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total des dépôts -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase text-gray-400">{{ __('dashboard.cards.total_deposits') }}</span>
                    <span class="p-2 rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                        <x-fas-database class="size-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</p>
            </div>

            <!-- En attente -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase text-gray-400">{{ __('dashboard.cards.pending') }}</span>
                    <span class="p-2 rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300">
                        <x-fas-clock class="size-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $stats['pending'] }}</p>
            </div>

            <!-- Validés -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase text-gray-400">{{ __('dashboard.cards.validated') }}</span>
                    <span class="p-2 rounded-lg bg-teal-50 text-teal-700 dark:bg-teal-900/30 dark:text-teal-300">
                        <x-fas-check-circle class="size-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-teal-700 dark:text-teal-400">{{ $stats['validated'] }}</p>
            </div>

            <!-- Publiés -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase text-gray-400">{{ __('dashboard.cards.published') }}</span>
                    <span class="p-2 rounded-lg bg-sky-50 text-sky-700 dark:bg-sky-900/30 dark:text-sky-300">
                        <x-fas-globe class="size-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-sky-700 dark:text-sky-400">{{ $stats['published'] }}</p>
            </div>
        </div>

        {{-- Ligne secondaire (Rejetés + Partenaires + Utilisateurs pour Admin) --}}
        @if (Auth::user()->hasRole(['admin', 'manager']))
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase text-gray-400">{{ __('dashboard.cards.rejected') }}</span>
                        <p class="mt-1 text-xl font-bold text-rose-600 dark:text-rose-400">{{ $stats['rejected'] }}</p>
                    </div>
                    <x-fas-times-circle class="size-6 text-rose-500/80" />
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase text-gray-400">{{ __('dashboard.cards.partners') }}</span>
                        <p class="mt-1 text-xl font-bold text-gray-900 dark:text-white">{{ $stats['partners'] }}</p>
                    </div>
                    <x-fas-handshake class="size-6 text-emerald-600/80" />
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase text-gray-400">{{ __('dashboard.cards.users') }}</span>
                        <p class="mt-1 text-xl font-bold text-gray-900 dark:text-white">{{ $stats['users'] }}</p>
                    </div>
                    <x-fas-users class="size-6 text-emerald-600/80" />
                </div>
            </div>
        @endif

        {{-- Section Graphique de répartition + Top Partenaires --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Répartition par statut (Barres de progression) -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-4">
                    {{ __('dashboard.sections.status_distribution') }}
                </h2>

                @php
                    $totalSafe = max($stats['total'], 1);
                    $bars = [
                        ['label' => __('data.status.en_attente'), 'count' => $stats['pending'], 'color' => 'bg-amber-500'],
                        ['label' => __('data.status.valide'), 'count' => $stats['validated'], 'color' => 'bg-teal-600'],
                        ['label' => __('data.status.publie'), 'count' => $stats['published'], 'color' => 'bg-sky-600'],
                        ['label' => __('data.status.rejete'), 'count' => $stats['rejected'], 'color' => 'bg-rose-600'],
                    ];
                @endphp

                <div class="space-y-4">
                    @foreach ($bars as $bar)
                        @php $pct = round(($bar['count'] / $totalSafe) * 100); @endphp
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1 text-gray-700 dark:text-neutral-300">
                                <span>{{ $bar['label'] }}</span>
                                <span>{{ $bar['count'] }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden dark:bg-neutral-700">
                                <div class="h-full {{ $bar['color'] }} rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Top Partenaires -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-2xs dark:bg-neutral-800 dark:border-neutral-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-white mb-4">
                    {{ __('dashboard.sections.top_partners') }}
                </h2>

                @if ($topPartners->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-neutral-400">{{ __('dashboard.sections.no_data') }}</p>
                @else
                    <div class="space-y-3">
                        @foreach ($topPartners as $item)
                            <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 dark:bg-neutral-900/60">
                                <span class="text-sm font-medium text-gray-800 dark:text-neutral-200 truncate">
                                    {{ $item->partenaireName?->nom ?? '—' }}
                                </span>
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    {{ $item->total }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

                {{-- Tableau des derniers dépôts --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-2xs overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-neutral-700 flex items-center justify-between">
                <h2 class="text-base font-bold text-gray-800 dark:text-white">
                    {{ __('dashboard.sections.recent_deposits') }}
                </h2>
                <a href="{{ route('data.index') }}"
                    class="text-xs font-semibold text-emerald-700 hover:underline dark:text-emerald-400">
                    {{ __('dashboard.view_all_deposits') }} &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-neutral-900/60">
                        <tr>
                            <th class="px-6 py-3 text-start text-xs font-semibold uppercase text-gray-500">
                                {{ __('dashboard.columns.reference') }}
                            </th>
                            <th class="px-6 py-3 text-start text-xs font-semibold uppercase text-gray-500">
                                {{ __('dashboard.columns.title') }}
                            </th>
                            <th class="px-6 py-3 text-start text-xs font-semibold uppercase text-gray-500">
                                {{ __('dashboard.columns.partner') }}
                            </th>
                            <th class="px-6 py-3 text-start text-xs font-semibold uppercase text-gray-500">
                                {{ __('dashboard.columns.status') }}
                            </th>
                            <th class="px-6 py-3 text-start text-xs font-semibold uppercase text-gray-500">
                                {{ __('dashboard.columns.date') }}
                            </th>
                            <th class="px-6 py-3 text-end text-xs font-semibold uppercase text-gray-500">
                                {{ __('dashboard.columns.action') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                        @forelse ($recentDeposits as $deposit)
                            <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/40">
                                <td class="px-6 py-3.5 whitespace-nowrap font-mono text-xs font-semibold text-gray-800 dark:text-neutral-200">
                                    {{ $deposit->reference }}
                                </td>
                                <td class="px-6 py-3.5 text-gray-800 dark:text-neutral-200 font-medium">
                                    {{ $deposit->titre }}
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap text-gray-600 dark:text-neutral-400">
                                    {{ $deposit->partenaireName?->nom ?? '—' }}
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    @if ($deposit->statut)
                                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $deposit->statut->badgeColor() }}">
                                            {{ $deposit->statut->label() }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap text-xs text-gray-500 dark:text-neutral-400">
                                    {{ $deposit->created_at?->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap text-end">
                                    <a href="{{ route('data.show', $deposit) }}"
                                        class="py-1.5 px-3 inline-flex items-center gap-1.5 text-xs font-semibold rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-300 transition-colors">
                                        <x-fas-eye class="size-3.5" />
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500 dark:text-neutral-400">
                                    {{ __('dashboard.sections.no_data') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
