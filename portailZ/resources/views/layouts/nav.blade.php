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
                        {{ __('nav.home') }}
                    </a>



                </div>
            </div>

            <!-- Droite : Utilisateur connecté OU Bouton Login -->
            <div class="flex items-center gap-3">
                @auth
                    <div class="flex items-center gap-x-3">
                        <!-- Dropdown Utilisateur (Nom + Rôle + Préférences) -->
                        <div id="user-dropdown-wrapper" class="relative inline-flex">
                            <button id="hs-dropdown-user-menu" type="button" onclick="toggleUserMenu(event)"
                                class="py-1.5 px-2.5 inline-flex items-center gap-x-1.5 text-sm font-medium rounded-lg text-white hover:bg-white/10 focus:outline-none focus:bg-white/10 transition-colors cursor-pointer">
                                <span>{{ Auth::user()->name }}</span>
                                <svg id="user-menu-chevron" class="size-4 text-white/80 transition-transform duration-200"
                                    xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <!-- Contenu du Dropdown -->
                            <div id="user-menu-panel"
                                class="hidden absolute right-0 top-full mt-2 min-w-56 bg-white shadow-md rounded-xl border border-gray-200 p-1.5 z-50 dark:bg-neutral-800 dark:border-neutral-700"
                                aria-labelledby="hs-dropdown-user-menu">

                                <!-- En-tête : Email & Rôle de l'utilisateur -->
                                <div class="py-2 px-3 bg-gray-50 rounded-lg dark:bg-neutral-700/50 mb-1">
                                    <p class="text-xs text-gray-500 dark:text-neutral-400 truncate">
                                        {{ Auth::user()->email }}
                                    </p>
                                    <div class="mt-1.5">
                                        <span
                                            class="inline-flex items-center gap-x-1.5 py-0.5 px-2 rounded-md text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800/30 dark:text-blue-400">
                                            {{ Auth::user()->roleName->nom ?? __('nav.user') }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Lien vers les préférences -->
                                <a href="{{ route('profile.preferences') }}"
                                    class="flex items-center gap-x-2.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700 dark:hover:text-white">
                                    <svg class="shrink-0 size-4 text-gray-500 dark:text-neutral-400"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    {{ __('nav.preferences') }}
                                </a>
                            </div>
                        </div>

                        <!-- Bouton Logout avec icône uniquement -->
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" title="{{ __('nav.logout') }}" aria-label="{{ __('nav.logout') }}"
                                class="size-8 inline-flex justify-center items-center rounded-lg bg-red-600 text-white hover:bg-red-700 transition-colors cursor-pointer">
                                <svg class="shrink-0 size-4" xmlns="http://w3.org" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" x2="9" y1="12" y2="12" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="py-2 px-4 inline-flex items-center text-sm font-semibold rounded-lg bg-white text-emerald-800 hover:bg-emerald-50 transition-colors">
                        {{ __('nav.login') }}
                    </a>
                @endauth

                <!-- Cloche de notification autonome -->
                <div id="notif-dropdown-wrapper" class="relative inline-flex">
                    <button id="notif-dropdown-btn" type="button" onclick="toggleNotifMenu(event)"
                        class="relative size-9 inline-flex justify-center items-center rounded-lg border border-white/20 bg-white/10 text-white hover:bg-white/20 focus:outline-none transition-colors cursor-pointer"
                        aria-label="{{ __('nav.notifications') }}">
                        <!-- Icône Cloche (namespace SVG corrigé) -->
                        <svg class="shrink-0 size-4" xmlns="http://w3.org" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                        </svg>

                        <!-- Badge compteur -->
                        @if (Auth::user()->unreadNotifications->count() > 0)
                            <span
                                class="absolute -top-1.5 -end-1.5 inline-flex items-center py-0.5 px-1.5 rounded-full text-[11px] font-bold bg-red-500 text-white shadow-xs">
                                {{ Auth::user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown des notifications (sans hs-dropdown-menu ni opacity-0) -->
                    <div id="notif-menu-panel"
                        class="hidden absolute right-0 top-full mt-2 min-w-80 max-w-sm bg-white shadow-lg rounded-xl border border-gray-200 z-50 dark:bg-neutral-800 dark:border-neutral-700"
                        aria-labelledby="notif-dropdown-btn">

                        <!-- En-tête du dropdown -->
                        <div
                            class="px-4 py-3 border-b border-gray-200 dark:border-neutral-700 flex items-center justify-between">
                            <span class="text-sm font-semibold text-gray-800 dark:text-white">
                                {{ __('nav.notifications') }}
                            </span>
                            @if (Auth::user()->unreadNotifications->count() > 0)
                                <form action="{{ route('notifications.markAllRead') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="text-xs text-blue-600 hover:underline dark:text-blue-400 cursor-pointer">
                                        {{ __('nav.mark_all_read') }}
                                    </button>
                                </form>
                            @endif
                        </div>

                        <!-- Liste des notifications -->
                        <div class="max-h-72 overflow-y-auto divide-y divide-gray-200 dark:divide-neutral-700">
                            @forelse(Auth::user()->unreadNotifications as $notification)
                                <a href="{{ route('notifications.read', $notification->id) }}"
                                    class="p-4 flex items-start gap-x-3 hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition">
                                    <span class="mt-1.5 size-2 shrink-0 rounded-full bg-blue-600"></span>
                                    <div class="grow">
                                        <p class="text-sm font-medium text-gray-800 dark:text-neutral-200">
                                            {{ $notification->data['title'] }}
                                        </p>
                                        <p class="text-xs text-gray-600 dark:text-neutral-400 mt-0.5">
                                            {{ $notification->data['message'] }}
                                        </p>
                                        <p class="text-[11px] text-gray-400 mt-1">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </a>
                            @empty
                                <div class="p-6 text-center text-sm text-gray-500 dark:text-neutral-400">
                                    {{ __('nav.no_notifications') }}
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>

                <div class="ms-auto flex items-center gap-x-3">
                    <!-- Sélecteur de langue (1 = FR, 2 = EN) -->
                    <form action="{{ route('lang.switch') }}" method="POST"
                        class="inline-flex rounded-lg border border-white/20 bg-white/10 p-0.5 text-xs font-semibold">
                        @csrf
                        <button type="submit" name="lang" value="1"
                            class="px-2 py-1 rounded-md transition-colors cursor-pointer {{ app()->getLocale() === 'fr' ? 'bg-white text-gray-900 shadow-sm' : 'text-white/80 hover:text-white' }}">
                            FR
                        </button>
                        <button type="submit" name="lang" value="2"
                            class="px-2 py-1 rounded-md transition-colors cursor-pointer {{ app()->getLocale() === 'en' ? 'bg-white text-gray-900 shadow-sm' : 'text-white/80 hover:text-white' }}">
                            EN
                        </button>
                    </form>


                </div>

            </div>

        </div>
    </div>
</nav>

<script>
    function toggleUserMenu(event) {
        event.stopPropagation();
        const panel = document.getElementById('user-menu-panel');
        const chevron = document.getElementById('user-menu-chevron');
        panel.classList.toggle('hidden');
        chevron.classList.toggle('rotate-180');
    }

    document.addEventListener('click', function(event) {
        const wrapper = document.getElementById('user-dropdown-wrapper');
        const panel = document.getElementById('user-menu-panel');
        const chevron = document.getElementById('user-menu-chevron');
        if (wrapper && !wrapper.contains(event.target)) {
            panel.classList.add('hidden');
            chevron.classList.remove('rotate-180');
        }
    });
</script>
<script>
    function toggleNotifMenu(event) {
        event.stopPropagation();
        document.getElementById('user-menu-panel')?.classList.add('hidden');
        document.getElementById('user-menu-chevron')?.classList.remove('rotate-180');
        document.getElementById('notif-menu-panel')?.classList.toggle('hidden');
    }

    function toggleUserMenu(event) {
        event.stopPropagation();
        document.getElementById('notif-menu-panel')?.classList.add('hidden');
        document.getElementById('user-menu-panel')?.classList.toggle('hidden');
        document.getElementById('user-menu-chevron')?.classList.toggle('rotate-180');
    }

    document.addEventListener('click', function(event) {
        const notifWrapper = document.getElementById('notif-dropdown-wrapper');
        const userWrapper = document.getElementById('user-dropdown-wrapper');

        if (notifWrapper && !notifWrapper.contains(event.target)) {
            document.getElementById('notif-menu-panel')?.classList.add('hidden');
        }
        if (userWrapper && !userWrapper.contains(event.target)) {
            document.getElementById('user-menu-panel')?.classList.add('hidden');
            document.getElementById('user-menu-chevron')?.classList.remove('rotate-180');
        }
    });
</script>
