<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ENEAM PV Archive') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        x-data="{ sidebarOpen: false }"
        class="bg-[#F5F7FA] font-sans text-slate-900 antialiased min-h-screen flex flex-col"
    >
        <!-- Left Sidebar Navigation -->
        @include('layouts.navigation')

        <!-- Main Wrapper (Offset for Left Sidebar on large screens) -->
        <div class="lg:pl-60 flex-1 flex flex-col min-h-screen min-w-0">
            <!-- Top Header Bar -->
            <header class="px-4 sm:px-6 lg:px-8 pt-5 pb-3 flex flex-wrap items-start sm:items-center justify-between gap-4 shrink-0">
                <!-- Left: Mobile Hamburger + Greeting (Dashboard) or Page Context -->
                <div class="flex items-start sm:items-center gap-3 min-w-0">
                    <button
                        @click="sidebarOpen = true"
                        type="button"
                        class="lg:hidden inline-flex items-center justify-center p-2 -ml-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1438B8] transition-colors"
                        aria-label="Ouvrir le menu latéral"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    @if(request()->routeIs('dashboard'))
                        @php
                            $headerProgram = Auth::user()->isCd()
                                ? \App\Models\Program::find(Auth::user()->program_id)
                                : null;
                        @endphp
                        <div class="min-w-0">
                            <h2 class="text-[24px] sm:text-[28px] font-normal text-slate-400 tracking-tight leading-tight truncate">
                                Bonjour, <span class="font-bold text-slate-900">{{ Auth::user()->name }}</span>
                            </h2>
                            <p class="text-[13px] text-slate-500 mt-0.5 truncate">
                                @if(Auth::user()->isDa())
                                    Direction Académique — Suivi global des procès-verbaux de délibération
                                @else
                                    Chef de filière{{ $headerProgram ? ' (' . $headerProgram->name . ')' : '' }} — Suivi des procès-verbaux de délibération
                                @endif
                            </p>
                        </div>
                    @else
                        <div class="hidden sm:flex items-center gap-2 text-[13px] text-slate-500">
                            <span class="font-medium text-slate-700">ENEAM PV Archive</span>
                            <span class="text-slate-300">/</span>
                            <span>
                                @if(Auth::user()->isDa())
                                    Direction Académique
                                @else
                                    Chef de filière
                                @endif
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Right Corner: Role Pill + User Profile & Logout -->
                <div class="flex items-center gap-3 ml-auto">
                    <div class="hidden sm:inline-flex items-center rounded-full border border-[#1438B8]/25 bg-white p-0.5 text-[12px] font-medium shadow-2xs">
                        <span class="px-3 py-1 rounded-full bg-[#1438B8] text-white font-semibold">
                            {{ Auth::user()->isDa() ? 'Direction Académique (DA)' : 'Chef de filière (CD)' }}
                        </span>
                        <span class="px-3 py-1 text-slate-600 truncate max-w-[160px]">
                            {{ Auth::user()->name }}
                        </span>
                    </div>

                    <div
                        class="w-9 h-9 rounded-full bg-[#1438B8] text-white text-[13px] font-bold flex items-center justify-center shrink-0 shadow-2xs select-none"
                        title="{{ Auth::user()->name }}"
                    >
                        {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-slate-200 bg-white hover:border-red-200 hover:bg-red-50 text-[12px] font-medium text-slate-600 hover:text-red-600 transition-colors cursor-pointer shadow-2xs"
                            title="Se déconnecter de l'application"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span class="hidden md:inline">Déconnexion</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Session Alerts -->
            @if (session('success') || session('status'))
                <div class="w-full px-4 sm:px-6 lg:px-8 pt-2">
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-[13px] font-medium flex items-center gap-2 shadow-2xs">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>{{ session('success') ?? session('status') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="w-full px-4 sm:px-6 lg:px-8 pt-2">
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-[13px] font-medium flex items-center gap-2 shadow-2xs">
                        <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <!-- Main Page Content Slot -->
            <main class="w-full flex-1 px-4 sm:px-6 lg:px-8 py-4">
                {{ $slot }}
            </main>

            <!-- Institutional Footer -->
            <footer class="w-full border-t border-slate-200/80 py-4 px-4 sm:px-6 lg:px-8 mt-auto text-[12px] text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>ENEAM PV Archive — Gestion et archivage des procès-verbaux de délibération</span>
                <span>Copyright © {{ date('Y') }} ENEAM</span>
            </footer>
        </div>
    </body>
</html>
