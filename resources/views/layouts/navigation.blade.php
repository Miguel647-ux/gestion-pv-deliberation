<!-- Sidebar Navigation (ENEAM PV) -->
<aside
    :class="sidebarOpen ? 'translate-x-0 shadow-xl lg:shadow-none' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-50 w-60 bg-[#F5F7FA] flex flex-col justify-start transition-transform duration-200 ease-in-out shrink-0"
>
    <div class="flex flex-col flex-1 overflow-y-auto px-3 pb-6">
        <!-- Brand Header -->
        <div class="h-16 flex items-center justify-between px-2 pt-2 mb-3">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2.5 group">
                <span class="hidden lg:inline-flex text-slate-700 group-hover:text-slate-900">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </span>
                                <img
                    src="{{ asset('images/logo-eneam.png') }}"
                    alt="Logo de l'ENEAM"
                    class="h-10 w-auto shrink-0"
                >
                <span class="text-[18px] font-bold tracking-tight text-slate-900">
                    ENEAM <span class="text-[#1438B8]">PV</span>
                </span>
            </a>

            <button
                @click="sidebarOpen = false"
                type="button"
                class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-white"
                aria-label="Fermer le menu"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="space-y-1" aria-label="Navigation principale">
            <!-- Tableau de bord -->
            @php $isDashboard = request()->routeIs('dashboard'); @endphp
            <a
                href="{{ route('dashboard') }}"
                @if($isDashboard) aria-current="page" @endif
                class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13.5px] transition-all {{ $isDashboard ? 'bg-white text-[#1438B8] font-semibold shadow-[0_1px_4px_rgba(15,23,42,0.06)]' : 'text-slate-600 font-medium hover:bg-[#1438B8] hover:text-white' }}"
            >
                <svg class="w-[18px] h-[18px] shrink-0 {{ $isDashboard ? 'text-[#1438B8]' : 'text-slate-500 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM13 5a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1h-5a1 1 0 01-1-1V5zM4 14a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1v-5zM13 14a1 1 0 011-1h5a1 1 0 011 1v5a1 1 0 01-1 1h-5a1 1 0 01-1-1v-5z"></path>
                </svg>
                <span>Tableau de bord</span>
            </a>

            <!-- Groupe Procès-verbaux -->
            <div class="pt-5 pb-1.5 px-3.5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-700">
                    Procès-verbaux
                </span>
            </div>

            <!-- Liste des PV -->
            @php $isPvsList = request()->routeIs('pvs.index', 'pvs.show', 'pvs.edit'); @endphp
            <a
                href="{{ route('pvs.index') }}"
                @if($isPvsList) aria-current="page" @endif
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] font-medium text-slate-600 hover:text-[#1438B8] transition-colors duration-200"
            >
                <svg class="w-[18px] h-[18px] shrink-0 {{ $isPvsList ? 'text-[#1438B8]' : 'text-slate-500 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Liste des PV</span>
            </a>

            <!-- Ajouter des PV -->
            @can('create', App\Models\DeliberationPv::class)
                @php $isPvsCreate = request()->routeIs('pvs.create'); @endphp
                <a
                    href="{{ route('pvs.create') }}"
                    @if($isPvsCreate) aria-current="page" @endif
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] font-medium text-slate-600 hover:text-[#1438B8] transition-colors duration-200"
                >
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isPvsCreate ? 'text-[#1438B8]' : 'text-slate-500 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Ajouter des PV</span>
                </a>
            @endcan

            <!-- Sections d'administration DA -->
            @if(Auth::user()->isDa())
                <div class="pt-5 pb-1.5 px-3.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-700">
                        Administration
                    </span>
                </div>

                <!-- Années académiques -->
                @php $isYears = request()->routeIs('admin.years.*'); @endphp
                <a
                    href="{{ route('admin.years.index') }}"
                    @if($isYears) aria-current="page" @endif
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] font-medium text-slate-600 hover:text-[#1438B8] transition-colors duration-200"
                >
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isYears ? 'text-[#1438B8]' : 'text-slate-500 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>Années académiques</span>
                </a>

                <!-- Utilisateurs -->
                @php $isUsers = request()->routeIs('admin.users.*'); @endphp
                <a
                    href="{{ route('admin.users.index') }}"
                    @if($isUsers) aria-current="page" @endif
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] font-medium text-slate-600 hover:text-[#1438B8] transition-colors duration-200"
                >
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isUsers ? 'text-[#1438B8]' : 'text-slate-500 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span>Utilisateurs</span>
                </a>

                <!-- Journal -->
                @php $isLogs = request()->routeIs('admin.logs.*'); @endphp
                <a
                    href="{{ route('admin.logs.index') }}"
                    @if($isLogs) aria-current="page" @endif
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] font-medium text-slate-600 hover:text-[#1438B8] transition-colors duration-200"
                >
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isLogs ? 'text-[#1438B8]' : 'text-slate-500 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Journal</span>
                </a>
            @endif

          <!-- Bloc Profil et Déconnexion en bas de la sidebar -->
<div class="mt-auto pt-4 border-t border-slate-200/60 w-full space-y-1">
    
    <!-- Mon Profil -->
    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] font-medium text-slate-600 hover:text-[#1438B8] hover:bg-[#EEF2FF] transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
        </svg>
        <span>Mon profil</span>
    </a>

    <!-- Déconnexion -->
    <form method="POST" action="{{ route('logout') }}" class="w-full">
        @csrf
        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] font-medium text-red-600 hover:bg-red-50 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            <span>Déconnexion</span>
        </button>
    </form>
</div>  
        </nav>
    </div>
</aside>

<!-- Mobile Overlay Backdrop -->
<div
    x-show="sidebarOpen"
    @click="sidebarOpen = false"
    x-cloak
    class="fixed inset-0 z-40 bg-slate-900/30 lg:hidden backdrop-blur-xs transition-opacity"
></div>
