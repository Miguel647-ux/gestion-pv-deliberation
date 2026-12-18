<x-app-layout>
    <div class="w-full space-y-6">

        @php
            // Calcul du pourcentage pour le graphique circulaire
            $percentArchived = $stats['total'] > 0 ? round(($stats['archive'] / $stats['total']) * 100) : 0;

    // Tableau de couleurs vives pour distinguer les filières
    $chartColors = ['#1438B8', '#15803d', '#eab308', '#ea580c', '#9333ea', '#db2777', '#0ea5e9', '#64748b'];
    $currentOffset = 0;
        @endphp

                <!-- Bandeau ENEAM + actions rapides -->
        <section class="bg-[#1438B8] rounded-2xl px-6 py-6 sm:px-8 flex flex-col md:flex-row md:items-center gap-6">
                       <div
                class="shrink-0 bg-white flex items-center justify-center overflow-hidden"
                style="width:110px;height:104px;border-radius:50%;"
            >
                <img
                    src="{{ asset('images/logo-eneam.png') }}"
                    alt="Logo de l'ENEAM"
                    style="width:100%;height:100%;object-fit:contain;"
                >
            </div>

            <div class="flex-1 min-w-0">
                <p class="text-[13px] text-blue-100">
                    {{ Auth::user()->isDa() ? 'Direction Académique' : 'Chef Département' }}
                </p>
                <h1 class="text-[22px] sm:text-[26px] font-bold text-white leading-tight mt-1">
                    École Nationale d'Économie Appliquée et de Management
                </h1>
                <p class="text-[13px] text-blue-100 mt-1.5">
                    Synthèse des procès-verbaux de délibération
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 md:self-end">
                <a
                    href="{{ route('pvs.index') }}"
                    class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 text-white font-medium text-[13px] px-4 py-2.5 rounded-lg transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>Rechercher un PV</span>
                </a>

                @can('create', \App\Models\DeliberationPv::class)
                    <a
                        href="{{ route('pvs.create') }}"
                        class="inline-flex items-center gap-2 bg-white hover:bg-blue-50 text-[#1438B8] font-semibold text-[13px] px-4 py-2.5 rounded-lg transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Ajouter des PV</span>
                    </a>
                @endcan
            </div>
        </section>

        <!-- 4 KPI Cards -->
               <div class="grid grid-cols-1 {{ Auth::user()->isDa() ? 'md:grid-cols-3' : '' }} gap-6 mt-6">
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
      <!-- Nouveaux Graphiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            
                        <!-- 1. Graphique Circulaire (Donut) par Filière -->
            @if(Auth::user()->isDa())
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6 flex flex-col justify-between min-h-[320px]">
                <div>
                    <h3 class="text-[15px] font-bold text-slate-900">Répartition par Filière</h3>
                    <p class="text-[12px] text-slate-500">Proportion des PV par département</p>
                </div>
                
                <div class="flex items-center justify-center py-4 flex-1">
                    <div class="relative w-36 h-36 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            @if($stats['total'] > 0)
                                @foreach($stats['parFiliere'] as $index => $item)
                                    @php
                                        $percent = ($item->total / $stats['total']) * 100;
                                        // On récupère une couleur en bouclant si on a plus de 8 filières
                                        $color = $chartColors[$index % count($chartColors)];
                                        
                                        // Calcul de l'espace vide et de la position du segment
                                        $dashArray = $percent . " " . (100 - $percent);
                                        $dashOffset = 100 - $currentOffset;
                                        
                                        $currentOffset += $percent;
                                    @endphp
                                    <!-- Segment de la filière -->
                                    <circle cx="18" cy="18" r="16" fill="none" 
                                            stroke="{{ $color }}" stroke-width="4" 
                                            stroke-dasharray="{{ $dashArray }}" 
                                            stroke-dashoffset="{{ $dashOffset }}" 
                                            stroke-linecap="round"></circle>
                                @endforeach
                            @else
                                <!-- Fond gris si aucun PV -->
                                <circle cx="18" cy="18" r="16" fill="none" stroke="#f1f5f9" stroke-width="4"></circle>
                            @endif
                        </svg>
                        <div class="absolute flex flex-col items-center">
                            <span class="text-2xl font-bold text-slate-900">{{ $stats['total'] }}</span>
                            <span class="text-[10px] text-slate-500 uppercase font-semibold">PV Total</span>
                        </div>
                    </div>
                </div>
            

                <!-- Légende -->
                <div class="grid grid-cols-2 gap-x-2 gap-y-1.5 text-[11px] border-t border-slate-100 pt-3 mt-auto max-h-[80px] overflow-y-auto">
                    @foreach($stats['parFiliere'] as $index => $item)
                        <div class="flex items-center gap-1.5 truncate">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $chartColors[$index % count($chartColors)] }}"></span>
                            <span class="text-slate-600 truncate">{{ $item->code }} ({{ $item->total }})</span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

           

            <!-- 3. Couverture annuelle -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6 flex flex-col min-h-[320px]">
                <h3 class="text-[15px] font-bold text-slate-900 mb-1">Couverture annuelle</h3>
                <p class="text-[12px] text-slate-500 mb-5">PV enregistrés par année académique</p>
                
                <div class="space-y-3 flex-1 overflow-y-auto">
                    @forelse($stats['parAnnee'] as $item)
                        <div class="flex justify-between items-center bg-slate-50 p-3 rounded-lg border border-slate-100">
                            <span class="font-medium text-slate-700">{{ $item->label }}</span>
                            <span class="bg-white border border-slate-200 text-slate-700 text-[12px] font-bold px-2.5 py-1 rounded-md shadow-sm">{{ $item->total }} PV</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 italic">Aucune donnée.</p>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Derniers PV répertoriés (préservé de l'ancien dashboard) -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6 mt-6">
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