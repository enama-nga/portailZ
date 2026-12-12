
@php use App\Models\Environment; @endphp
<nav class="bg-emerald-700 border-b border-emerald-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Gauche : Logo + Liens de navigation -->
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <img class="h-8 w-auto" src="{{ asset('images/logo.png') }}" alt="Portail Z">
                    </a>
                </div>

                <div class="hidden sm:-my-px sm:ms-6 sm:flex sm:space-x-8">
                    <!-- Lien actif -->
                    <a href="{{ route('home') }}"
                       class="border-white text-white inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                        {{ __('Home') }}
                    </a>

                    <!-- Lien standard -->
                    <a href="{{ route('environments.index') }}"
                       class="border-transparent text-emerald-100 hover:border-emerald-200 hover:text-white inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                        {{ __('Environments') }}
                    </a>

                    <!-- Menu avec Dropdown (Preline UI) -->
                    <div class="hs-dropdown relative inline-flex items-center">
                        <button id="hs-nav-dropdown" type="button"
                                class="hs-dropdown-toggle border-transparent text-emerald-100 hover:border-emerald-200 hover:text-white inline-flex items-center gap-1.5 px-1 pt-1 h-full border-b-2 text-sm font-medium focus:outline-hidden">
                            {{ __('Management') }}
                            <svg class="hs-dropdown-open:rotate-180 size-4 transition-transform" xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-48 bg-white shadow-md rounded-lg p-1.5 mt-2 border border-gray-200 dark:bg-neutral-800 dark:border-neutral-700 z-50"
                             aria-labelledby="hs-nav-dropdown">
                            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700"
                               href="#">
                                {{ __('Users') }}
                            </a>
                            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700"
                               href="#">
                                {{ __('Audit Logs') }}
                            </a>
                            <div class="my-1 border-t border-gray-200 dark:border-neutral-700"></div>
                            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700"
                               href="#">
                                {{ __('Settings') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Droite : Utilisateur connecté OU Bouton Login -->
            <div class="flex items-center gap-3">
                @auth
                    <!-- Dropdown Utilisateur connecté -->
                    <div class="hs-dropdown relative inline-flex">
                        <button id="hs-user-dropdown" type="button"
                                class="hs-dropdown-toggle inline-flex items-center gap-2 py-1.5 px-3 rounded-lg text-sm font-medium bg-emerald-800/70 hover:bg-emerald-800 text-white border border-emerald-600 focus:outline-hidden transition-colors">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="hs-dropdown-open:rotate-180 size-4 transition-transform" xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-44 bg-white shadow-md rounded-lg p-1.5 mt-2 border border-gray-200 dark:bg-neutral-800 dark:border-neutral-700 z-50"
                             aria-labelledby="hs-user-dropdown">
                            <a class="flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700"
                               href="#">
                                {{ __('Profile') }}
                            </a>

                            <form method="POST" action="">
                                @csrf
                                <button type="submit"
                                        class="w-full text-start flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-neutral-700">
                                    {{ __('Logout') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Bouton Login si visiteur non connecté -->
                    <a href="#"
                       class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-white text-emerald-800 hover:bg-emerald-50 shadow-2xs transition-colors">
                        {{ __('Login') }}
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
