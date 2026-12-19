@php
    $isIngestionActive = request()->routeIs('data.*');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <title>@yield('title', __('main.default_title'))</title>

    @vite(['resources/css/app.css', 'resources/css/datatables.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen flex flex-col bg-gray-50 dark:bg-neutral-900" x-data="{
    sidebarWidth: parseInt(localStorage.getItem('sidebarWidth')) || 260,
    collapsed: localStorage.getItem('sidebarCollapsed') === 'true',
    isResizing: false,
    mobileOpen: false,
    startResize() {
        this.isResizing = true;
        document.body.classList.add('select-none', 'cursor-col-resize');
    },
    doResize(e) {
        if (!this.isResizing) return;
        let newWidth = e.clientX;
        if (newWidth < 90) {
            this.collapsed = true;
        } else {
            this.collapsed = false;
            this.sidebarWidth = Math.min(Math.max(newWidth, 200), 420);
            localStorage.setItem('sidebarWidth', this.sidebarWidth);
        }
        localStorage.setItem('sidebarCollapsed', this.collapsed);
    },
    stopResize() {
        if (!this.isResizing) return;
        this.isResizing = false;
        document.body.classList.remove('select-none', 'cursor-col-resize');
    },
    toggleCollapse() {
        this.collapsed = !this.collapsed;
        localStorage.setItem('sidebarCollapsed', this.collapsed);
    }
}"
    @mousemove.window="doResize($event)" @mouseup.window="stopResize()">

    <!-- Barre de navigation supérieure -->
    <header class="sticky top-0 z-50">
        @include('layouts.nav')
    </header>

    <!-- Corps principal : Sidebar + Contenu -->
    <div class="flex flex-1 min-h-0 relative">

        <!-- Fond sombre mobile quand le menu est ouvert -->
        <div x-show="mobileOpen" x-transition.opacity @click="mobileOpen = false"
            class="fixed inset-0 z-30 bg-gray-900/50 lg:hidden" style="display: none;"></div>

        <!-- Menu latéral (Sidebar) avec effet de resize -->
        <aside :style="'width: ' + (collapsed ? 72 : sidebarWidth) + 'px'"
            :class="{
                'transition-all duration-200': !isResizing,
                '-translate-x-full lg:translate-x-0': !mobileOpen,
                'translate-x-0': mobileOpen
            }"
            class="fixed lg:static inset-y-0 left-0 z-40 shrink-0 bg-white border-r border-gray-200 dark:bg-neutral-800 dark:border-neutral-700 flex flex-col justify-between select-none">

            <!-- Liens du menu latéral -->
            <div class="p-3 space-y-1.5 overflow-y-auto overflow-x-hidden">
                <!-- Bouton Réduire / Agrandir -->
                <div
                    class="flex items-center justify-between pb-2 mb-2 border-b border-gray-100 dark:border-neutral-700">
                    <span x-show="!collapsed"
                        class="px-2 text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-neutral-500 truncate">
                        {{ __('main.navigation') }}
                    </span>
                    <button type="button" @click="toggleCollapse()"
                        class="p-1.5 rounded-lg text-gray-500 hover:bg-emerald-50 hover:text-emerald-700 dark:text-neutral-400 dark:hover:bg-neutral-700 ms-auto cursor-pointer"
                        title="{{ __('main.toggle_sidebar') }}">
                        <svg class="size-4 transition-transform duration-200" :class="{ 'rotate-180': collapsed }"
                            xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </button>
                </div>

                <!-- Accueil -->
                <a href="{{ route('home') }}" @class([
                    'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                    'bg-emerald-700 text-white shadow-2xs' => request()->routeIs('home'),
                    'text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 dark:text-neutral-300 dark:hover:bg-neutral-700' => !request()->routeIs(
                        'home'),
                ]) title="{{ __('main.home') }}">
                    <x-fas-home class="size-4 shrink-0" />
                    <span x-show="!collapsed" class="truncate">{{ __('main.home') }}</span>
                </a>

                <!-- Menu Ingestion avec sous-menus (Dépôts, Liste des dépôts) -->
                <div x-data="{ openIngestion: @js($isIngestionActive) }" class="space-y-1">
                    <button type="button"
                        @click="if (collapsed) { collapsed = false; openIngestion = true; } else { openIngestion = !openIngestion; }"
                        @class([
                            'w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors cursor-pointer',
                            'bg-emerald-50 text-emerald-800 font-semibold dark:bg-neutral-700 dark:text-white' => $isIngestionActive,
                            'text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 dark:text-neutral-300 dark:hover:bg-neutral-700' => !$isIngestionActive,
                        ]) title="{{ __('main.ingestion') }}">
                        <div class="flex items-center gap-3 min-w-0">
                            <x-fas-file-import class="size-4 shrink-0" />
                            <span x-show="!collapsed" class="truncate">{{ __('main.ingestion') }}</span>
                        </div>
                        <svg x-show="!collapsed" :class="{ 'rotate-180': openIngestion }"
                            class="size-4 shrink-0 transition-transform duration-200" xmlns="http://w3.org"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <!-- Sous-menus -->
                    <div x-show="openIngestion && !collapsed" x-transition class="ps-6 space-y-1"
                        @if (!$isIngestionActive) style="display: none;" @endif>

                        <!-- Sous-menu : Dépôts -->
                        <a href="{{ Route::has('data.create') ? route('data.create') : '#' }}"
                            @class([
                                'flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-colors',
                                'bg-emerald-700 text-white shadow-2xs' => request()->routeIs('data.create'),
                                'text-gray-600 hover:bg-emerald-50 hover:text-emerald-800 dark:text-neutral-400 dark:hover:bg-neutral-700' => !request()->routeIs(
                                    'data.create'),
                            ])>
                            <x-fas-cloud-upload-alt class="size-3.5 shrink-0" />
                            <span class="truncate">{{ __('main.deposits') }}</span>
                        </a>

                        <!-- Sous-menu : Liste des dépôts -->
                        <a href="{{ Route::has('data.index') ? route('data.index') : '#' }}"
                            @class([
                                'flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-colors',
                                'bg-emerald-700 text-white shadow-2xs' => request()->routeIs(
                                    'data.index',
                                    'data.show'),
                                'text-gray-600 hover:bg-emerald-50 hover:text-emerald-800 dark:text-neutral-400 dark:hover:bg-neutral-700' => !request()->routeIs(
                                    'data.index',
                                    'data.show'),
                            ])>
                            <x-fas-list class="size-3.5 shrink-0" />
                            <span class="truncate">{{ __('main.deposits_list') }}</span>
                        </a>
                    </div>
                </div>
                @if (Auth::user()->hasRole(['admin']))
                    <!-- Partenaires -->
                    <a href="{{ route('partenaires.index') }}" @class([
                        'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                        'bg-emerald-700 text-white shadow-2xs' => request()->routeIs(
                            'partenaires.*'),
                        'text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 dark:text-neutral-300 dark:hover:bg-neutral-700' => !request()->routeIs(
                            'partenaires.*'),
                    ])
                        title="{{ __('main.partners') }}">
                        <x-fas-handshake class="size-4 shrink-0" />
                        <span x-show="!collapsed" class="truncate">{{ __('main.partners') }}</span>
                    </a>

                    <!-- Utilisateurs -->
                    <a href="{{ route('users.index') }}" @class([
                        'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                        'bg-emerald-700 text-white shadow-2xs' => request()->routeIs('users.*'),
                        'text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 dark:text-neutral-300 dark:hover:bg-neutral-700' => !request()->routeIs(
                            'users.*'),
                    ]) title="{{ __('main.users') }}">
                        <x-fas-users class="size-4 shrink-0" />
                        <span x-show="!collapsed" class="truncate">{{ __('main.users') }}</span>
                    </a>

                    <!-- Rôles -->
                    <a href="{{ route('roles.index') }}" @class([
                        'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                        'bg-emerald-700 text-white shadow-2xs' => request()->routeIs('roles.*'),
                        'text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 dark:text-neutral-300 dark:hover:bg-neutral-700' => !request()->routeIs(
                            'roles.*'),
                    ]) title="{{ __('main.roles') }}">
                        <x-fas-user-shield class="size-4 shrink-0" />
                        <span x-show="!collapsed" class="truncate">{{ __('main.roles') }}</span>
                    </a>


                    <a href="{{ route('dashboard') }}" @class([
                        'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                        'bg-emerald-700 text-white shadow-2xs' => request()->routeIs('dashboard'),
                        'text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 dark:text-neutral-300 dark:hover:bg-neutral-700' => !request()->routeIs(
                            'dashboard'),
                    ])
                        title="{{ __('dashboard.menu') }}">
                        <x-fas-chart-pie class="size-4 shrink-0" />
                        <span x-show="!collapsed" class="truncate">{{ __('dashboard.menu') }}</span>
                    </a>

                    <a href="{{ route('audit.index') }}" @class([
                        'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                        'bg-emerald-700 text-white shadow-2xs' => request()->routeIs('audit.*'),
                        'text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 dark:text-neutral-300 dark:hover:bg-neutral-700' => !request()->routeIs(
                            'audit.*'),
                    ]) title="{{ __('audit.menu') }}">
                        <x-fas-history class="size-4 shrink-0" />
                        <span x-show="!collapsed" class="truncate">{{ __('audit.menu') }}</span>
                    </a>
                @endif


            </div>

            <!-- Indicateur de largeur en bas de la sidebar -->
            <div x-show="!collapsed"
                class="p-3 border-t border-gray-100 dark:border-neutral-700 text-xs text-gray-400 text-center truncate">
                {{ __('main.footer_org') }}
            </div>

            <!-- Poignée de redimensionnement (Drag Handle) sur la bordure droite -->
            <div @mousedown="startResize()"
                class="hidden lg:flex items-center justify-center absolute top-0 right-0 bottom-0 w-1.5 cursor-col-resize group hover:bg-emerald-600/30 transition-colors"
                title="{{ __('main.drag_to_resize') }}">
                <div class="w-0.5 h-8 rounded-full bg-gray-300 group-hover:bg-emerald-600 dark:bg-neutral-600"></div>
            </div>
        </aside>

        <!-- Zone de contenu principale -->
        <main class="flex-1 min-w-0 p-4 sm:p-6">
            <!-- Bouton ouverture menu mobile -->
            <div class="lg:hidden mb-4">
                <button type="button" @click="mobileOpen = true"
                    class="py-2 px-3 inline-flex items-center gap-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-700 shadow-2xs hover:bg-gray-50">
                    <x-fas-bars class="size-4" />
                    <span>{{ __('main.menu') }}</span>
                </button>
            </div>

            @yield('content')
        </main>
    </div>

    <!-- Footer fixé en bas -->
    @include('layouts.footer')

    <livewire:confirm-modal />

    @livewireScripts
    @stack('scripts')

</body>

</html>
