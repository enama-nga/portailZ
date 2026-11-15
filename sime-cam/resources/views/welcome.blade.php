<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ __('Welcome') }} - {{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        <!-- Styles -->
         @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col justify-between bg-stone-50 text-stone-900 antialiased dark:bg-neutral-950 dark:text-stone-100">
    <!-- En-tête de navigation -->
    <header class="mx-auto flex w-full max-w-5xl items-center justify-between p-6 lg:px-8">
        <div class="flex items-center gap-2">
            <span class="inline-block h-3 w-3 rounded-full bg-emerald-600"></span>
            <span class="text-base font-bold tracking-wide text-stone-900 dark:text-white">SIMECAM</span>
        </div>

        @if (Route::has('login'))
            <nav class="flex items-center gap-3 text-sm">
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-md bg-emerald-700 px-4 py-2 font-medium text-white shadow-xs transition hover:bg-emerald-800"
                    >
                        Tableau de bord
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-md px-4 py-2 font-medium text-stone-700 transition hover:bg-stone-200/70 dark:text-stone-200 dark:hover:bg-neutral-800"
                    >
                        Connexion
                    </a>

                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="rounded-md border border-stone-300 bg-white px-4 py-2 font-medium text-stone-900 shadow-xs transition hover:bg-stone-100 dark:border-neutral-700 dark:bg-neutral-900 dark:text-stone-100 dark:hover:bg-neutral-800"
                        >
                            Inscription
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <!-- Contenu principal -->
    <main class="mx-auto flex w-full max-w-5xl flex-1 items-center px-6 py-12 lg:px-8">
        <div class="w-full rounded-2xl border border-stone-200 bg-white p-8 shadow-sm dark:border-neutral-800 dark:bg-neutral-900 sm:p-12">
            <div class="max-w-3xl">
                <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20 dark:bg-emerald-950/50 dark:text-emerald-400">
                    Portail Officiel • DNSEC & ETEC
                </span>

                <h1 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 dark:text-white sm:text-4xl lg:text-5xl">
                    Bienvenue dans le Projet <span class="text-emerald-700 dark:text-emerald-400">SIMECAM</span>
                </h1>

                <p class="mt-6 text-base leading-relaxed text-stone-600 dark:text-stone-300 sm:text-lg">
                    Une plateforme d'échange de données administratives dans le cadre de la mise en œuvre du Dispositif National de suivi de l'emploi et de la main-d'œuvre (DNSEC) et des Enquêtes Trimestrielles sur l'emploi au Cameroun (ETEC).
                </p>

                @if (Route::has('login'))
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="rounded-lg bg-emerald-700 px-6 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-800"
                            >
                                Accéder à la plateforme
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="rounded-lg bg-emerald-700 px-6 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-800"
                            >
                                Se connecter
                            </a>
                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="rounded-lg border border-stone-300 px-6 py-3 text-sm font-semibold text-stone-800 transition hover:bg-stone-100 dark:border-neutral-700 dark:text-stone-200 dark:hover:bg-neutral-800"
                                >
                                    Créer un compte
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Pied de page -->
    <footer class="mx-auto w-full max-w-5xl p-6 text-center text-xs text-stone-500 dark:text-stone-400 lg:px-8">
        &copy; {{ date('Y') }} SIMECAM — Dispositif National de suivi de l'emploi et de la main-d'œuvre. Tous droits réservés.
    </footer>
</body>
