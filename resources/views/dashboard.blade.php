<x-app-layout>
    <div class="w-full space-y-6">
        <!-- Dashboard Subheader + Quick Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-[18px] font-bold text-slate-900 tracking-tight">
                    Tableau de bord
                </h1>
                <p class="text-[13px] text-slate-500 mt-0.5">
                    Synthèse documentaire globale des procès-verbaux de l'ENEAM.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('pvs.index') }}"
                    class="inline-flex items-center gap-2 bg-[#E5E7EB]/80 hover:bg-[#E5E7EB] text-slate-700 font-medium text-[13px] px-4 py-2.5 rounded-lg transition-colors"
                >
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>Rechercher un PV</span>
                </a>

                @can('create', \App\Models\DeliberationPv::class)
                    <a
                        href="{{ route('pvs.create') }}"
                        class="inline-flex items-center gap-2 bg-[#1438B8] hover:bg-[#102E99] text-white font-semibold text-[13px] px-4 py-2.5 rounded-lg transition-colors shadow-2xs"
                    >
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Ajouter des PV</span>
                    </a>
                @endcan
            </div>
        </div>

        <!-- 4 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <!-- Total des PV -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-[13px] font-medium text-slate-500">Total des PV</p>
                    <p class="text-[28px] font-bold text-slate-900 leading-none mt-2">{{ $stats['total'] }}</p>
                    <p class="text-[12px] text-slate-500 mt-2.5">
                        {{ Auth::user()->isDa() ? 'Toutes filières confondues' : 'Filière assignée' }}
                    </p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-[#EEF2FF] text-[#1438B8] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h3m4 4H8a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V18a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>

            <!-- PV soumis -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-[13px] font-medium text-slate-500">PV soumis</p>
                    <p class="text-[28px] font-bold text-slate-900 leading-none mt-2">{{ $stats['soumis'] }}</p>
                    <p class="text-[12px] text-slate-500 mt-2.5">En attente d'archivage</p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>

            <!-- PV archivés -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-[13px] font-medium text-slate-500">PV archivés</p>
                    <p class="text-[28px] font-bold text-slate-900 leading-none mt-2">{{ $stats['archive'] }}</p>
                    <p class="text-[12px] text-slate-500 mt-2.5">Archivés définitivement</p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                    </svg>
                </div>
            </div>

            <!-- Filières dotées / Années couvertes -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-5 flex items-start justify-between gap-3">
                <div>
                    <p class="text-[13px] font-medium text-slate-500">
                        {{ Auth::user()->isDa() ? 'Filières dotées' : 'Années couvertes' }}
                    </p>
                    <p class="text-[28px] font-bold text-slate-900 leading-none mt-2">
                        {{ Auth::user()->isDa() ? count($stats['parFiliere']) : count($stats['parAnnee']) }}
                    </p>
                    <p class="text-[12px] text-slate-500 mt-2.5">
                        @if(Auth::user()->isDa())
                            {{ count($stats['parAnnee']) }} {{ count($stats['parAnnee']) > 1 ? 'années couvertes' : 'année couverte' }}
                        @else
                            Historique numérisé
                        @endif
                    </p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-800 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                    </svg>
                </div>
            </div>
        </div>

        @php
            $anneesChrono = collect($stats['parAnnee'])->sortBy('label')->values();
            $maxAnnee = max(1, (int) ($anneesChrono->max('total') ?? 0));
            $yStep = max(1, (int) ceil($maxAnnee / 4));
            $yMax = $yStep * 4;
            $yTicks = [$yMax, $yStep * 3, $yStep * 2, $yStep, 0];

            $filieresList = collect($stats['parFiliere'])->values();
            $maxFiliere = max(1, (int) ($filieresList->max('total') ?? 0));
            $xStep = max(1, (int) ceil($maxFiliere / 3));
            $xMax = $xStep * 3;
            $xTicks = [0, $xStep, $xStep * 2, $xMax];
        @endphp

        <!-- 2 Graphiques côte à côte -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Graphique 1 : PV Par Année Académique (Barres verticales bleu royal) -->
            <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6 flex flex-col">
                <div class="mb-5">
                    <h2 class="text-[16px] font-bold text-slate-900">PV Par Année Académique</h2>
                    <p class="text-[12.5px] text-slate-500 mt-0.5">Volume de procès-verbaux enregistrés par rentrée</p>
                </div>

                @if($anneesChrono->isEmpty())
                    <div class="flex-1 min-h-[240px] flex items-center justify-center text-[13px] text-slate-400 italic">
                        Aucune session académique répertoriée.
                    </div>
                @else
                    <div class="flex-1 flex flex-col justify-end pt-2">
                        <div class="flex gap-3">
                            <!-- Y-axis ticks -->
                            <div class="flex flex-col justify-between h-[210px] text-[11px] text-slate-400 font-medium pr-1 text-right select-none">
                                @foreach($yTicks as $tick)
                                    <span class="leading-none -translate-y-1">{{ $tick }}</span>
                                @endforeach
                            </div>

                            <!-- Plot area -->
                            <div class="relative flex-1 h-[210px] border-l border-b border-slate-200">
                                <!-- Horizontal gridlines -->
                                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                                    @foreach($yTicks as $tick)
                                        <div class="w-full border-t {{ $loop->last ? 'border-transparent' : 'border-slate-100' }}"></div>
                                    @endforeach
                                </div>

                                <!-- Vertical bars -->
                                <div class="relative z-10 h-full flex items-end justify-around gap-4 px-4 sm:px-6">
                                    @foreach($anneesChrono as $annee)
                                        @php
                                            $barHeightPct = $yMax > 0 ? round(($annee->total / $yMax) * 100, 1) : 0;
                                        @endphp
                                        <div class="flex-1 max-w-[56px] h-full flex flex-col justify-end items-center group">
                                            <span class="text-[11px] font-semibold text-slate-700 mb-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                                {{ $annee->total }}
                                            </span>
                                            <div
                                                class="w-full bg-[#1438B8] hover:bg-[#102E99] rounded-t-lg transition-all duration-300"
                                                style="height: {{ $barHeightPct }}%;"
                                                title="{{ $annee->label }} : {{ $annee->total }} PV"
                                            ></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- X-axis labels -->
                        <div class="flex gap-3 mt-2">
                            <div class="w-6 shrink-0"></div>
                            <div class="flex-1 flex justify-around gap-4 px-4 sm:px-6">
                                @foreach($anneesChrono as $annee)
                                    <span class="flex-1 max-w-[56px] text-center text-[11.5px] font-medium text-slate-500 truncate">
                                        {{ $annee->label }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </section>

            <!-- Graphique 2 : PV Par Filière (Barres horizontales cyan) -->
            <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6 flex flex-col">
                <div class="mb-5">
                    <h2 class="text-[16px] font-bold text-slate-900">PV Par Filière</h2>
                    <p class="text-[12.5px] text-slate-500 mt-0.5">Répartition documentaire sur les filières de l'ENEAM</p>
                </div>

                @if($filieresList->isEmpty())
                    <div class="flex-1 min-h-[240px] flex items-center justify-center text-[13px] text-slate-400 italic">
                        Aucune donnée de filière enregistrée.
                    </div>
                @else
                    <div class="flex-1 flex flex-col justify-between">
                        <div class="relative space-y-2.5">
                            @foreach($filieresList as $filiere)
                                @php
                                    $barWidthPct = $xMax > 0 ? round(($filiere->total / $xMax) * 100, 1) : 0;
                                @endphp
                                <div class="grid grid-cols-12 items-center gap-3 group">
                                    <div
                                        class="col-span-5 text-right text-[12px] text-slate-600 font-medium truncate"
                                        title="{{ $filiere->name }} ({{ $filiere->code }})"
                                    >
                                        {{ $filiere->name }}
                                    </div>
                                    <div class="col-span-7 relative h-6 flex items-center border-l border-slate-200">
                                        <div
                                            class="h-5 bg-[#38C6FF] group-hover:bg-[#0EA5E9] rounded-r-md transition-all duration-300"
                                            style="width: {{ $barWidthPct }}%;"
                                            title="{{ $filiere->name }} : {{ $filiere->total }} PV"
                                        ></div>
                                        <span class="ml-2 text-[11px] font-semibold text-slate-600">
                                            {{ $filiere->total }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- X-axis scale -->
                        <div class="grid grid-cols-12 gap-3 mt-3 pt-1.5">
                            <div class="col-span-5"></div>
                            <div class="col-span-7 flex justify-between text-[11px] text-slate-400 font-medium border-t border-slate-200 pt-1.5 select-none">
                                @foreach($xTicks as $tick)
                                    <span>{{ $tick }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </section>
        </div>

        <!-- Derniers PV répertoriés (préservé de l'ancien dashboard) -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-[16px] font-bold text-slate-900">Derniers PV répertoriés</h2>
                    <p class="text-[12.5px] text-slate-500 mt-0.5">Les 5 derniers procès-verbaux ajoutés ou mis à jour</p>
                </div>
                <a
                    href="{{ route('pvs.index') }}"
                    class="text-[13px] font-semibold text-[#1438B8] hover:underline inline-flex items-center gap-1"
                >
                    <span>Consulter tout le registre</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>

            <div class="w-full overflow-x-auto mt-2">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[12px] font-semibold text-slate-500">
                            <th class="py-3 pr-4" scope="col">Classe</th>
                            <th class="py-3 px-4" scope="col">Filière</th>
                            <th class="py-3 px-4" scope="col">Année académique</th>
                            <th class="py-3 px-4" scope="col">Date de délibération</th>
                            <th class="py-3 px-4" scope="col">Statut</th>
                            <th class="py-3 pl-4 text-right" scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[13.5px]">
                        @forelse($latest as $pv)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 pr-4 whitespace-nowrap font-semibold text-slate-900">
                                    <a href="{{ route('pvs.show', $pv) }}" class="hover:text-[#1438B8] transition-colors">
                                        {{ $pv->class_name }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-600">
                                    {{ $pv->program?->name }} ({{ $pv->program?->code }})
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-600">
                                    {{ $pv->academicYear?->label ?? '—' }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-500">
                                    {{ $pv->deliberation_date ? $pv->deliberation_date->format('d/m/Y') : '—' }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <x-pv-status-badge :status="$pv->status" />
                                </td>
                                <td class="py-3.5 pl-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2 justify-end">
                                        <a
                                            href="{{ route('pvs.file', $pv) }}"
                                            target="_blank"
                                            class="px-3.5 py-1 rounded-full border border-slate-300 hover:border-slate-400 text-[12px] font-medium text-slate-700 hover:text-slate-900 transition-colors"
                                            title="Ouvrir directement dans le navigateur"
                                        >
                                            Ouvrir
                                        </a>
                                        <a
                                            href="{{ route('pvs.show', $pv) }}"
                                            class="px-3.5 py-1 rounded-full border border-sky-300 hover:bg-sky-50 text-[12px] font-medium text-sky-600 transition-colors"
                                        >
                                            Voir
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-[13px] text-slate-400 italic">
                                    Aucun procès-verbal disponible actuellement.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
