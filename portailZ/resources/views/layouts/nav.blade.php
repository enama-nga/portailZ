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
                        {{ __('Accueil') }}
                    </a>

                   
             
                </div>
            </div>

            <!-- Droite : Utilisateur connecté OU Bouton Login -->
            <div class="flex items-center gap-3">
                @auth
                    <span class="text-sm font-medium text-white">{{ Auth::user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="py-1.5 px-3 inline-flex items-center gap-x-1.5 text-sm font-semibold rounded-lg bg-red-600 text-white hover:bg-red-700 transition-colors cursor-pointer">
                            {{ __('Logout') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="py-2 px-4 inline-flex items-center text-sm font-semibold rounded-lg bg-white text-emerald-800 hover:bg-emerald-50 transition-colors">
                        {{ __('Login') }}
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
