<x-app-layout>
    @php
        $userIsDa = Auth::user()->isDa();
        $userProgram = Auth::user()->isCd() ? $programs->firstWhere('id', Auth::user()->program_id) : null;
        $activeFiltersCount = collect($filters)->filter(fn($v) => filled($v))->count();
    @endphp

    <div class="w-full space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-slate-900 tracking-tight">
                    Procès-verbaux
                </h1>
                <p class="text-[13px] text-slate-500 mt-0.5">
                    @if($userIsDa)
                        Recherchez et consultez les procès-verbaux de l'ensemble des filières de l'ENEAM.
                    @else
                        Recherchez et consultez les procès-verbaux de la filière {{ $userProgram?->name ?? '' }}.
                    @endif
                </p>
            </div>

            @can('create', \App\Models\DeliberationPv::class)
                <a
                    href="{{ route('pvs.create') }}"
                    class="inline-flex items-center gap-2 bg-[#1438B8] hover:bg-[#102E99] text-white font-semibold text-[13px] px-4 py-2.5 rounded-lg transition-colors shadow-2xs self-start sm:self-auto"
                >
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Ajouter des PV</span>
                </a>
            @endcan
        </div>

        <!-- Recherche Multicritère Card -->
        <section aria-label="Recherche multicritère" class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                <h2 class="text-[16px] font-bold text-slate-900">Recherche Multicritère</h2>
                <span class="text-[12.5px] font-medium text-slate-500">
                    {{ $pvs->total() }} {{ $pvs->total() > 1 ? 'documents trouvés' : 'document trouvé' }}
                </span>
            </div>

            <form method="GET" action="{{ route('pvs.index') }}" id="pvs-filter-form" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Classe -->
                <div class="flex flex-col gap-1.5">
                    <label for="filter_class_name" class="text-[12.5px] font-medium text-slate-700">Classe</label>
                    <input
                        type="text"
                        name="class_name"
                        id="filter_class_name"
                        value="{{ request('class_name', $filters['class_name'] ?? '') }}"
                        placeholder="Rechercher par classe"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors"
                    >
                </div>

                <!-- Année académique -->
                <div class="flex flex-col gap-1.5">
                    <label for="filter_academic_year" class="text-[12.5px] font-medium text-slate-700">Année académique</label>
                    <select
                        name="academic_year_id"
                        id="filter_academic_year"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                    >
                        <option value="">Toutes les années</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" @selected(request('academic_year_id', $filters['academic_year_id'] ?? '') == $year->id)>
                                {{ $year->label }}@if($year->is_active) (Active)@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filière -->
                <div class="flex flex-col gap-1.5">
                    <label for="filter_program" class="text-[12.5px] font-medium text-slate-700">Filière</label>
                    @if($userIsDa)
                        <select
                            name="program_id"
                            id="filter_program"
                            class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                        >
                            <option value="">Toutes les filières</option>
                            @foreach($programs as $prog)
                                <option value="{{ $prog->id }}" @selected(request('program_id', $filters['program_id'] ?? '') == $prog->id)>
                                    {{ $prog->name }} ({{ $prog->code }})
                                </option>
                            @endforeach
                        </select>
                    @else
                        <div class="w-full h-10 px-3 bg-slate-50 border border-slate-200 rounded-lg text-[13px] text-slate-700 flex items-center truncate">
                            {{ $userProgram?->name ?? 'Filière assignée' }} ({{ $userProgram?->code }})
                        </div>
                    @endif
                </div>

                <!-- Niveau -->
                <div class="flex flex-col gap-1.5">
                    <label for="filter_level" class="text-[12.5px] font-medium text-slate-700">Niveau</label>
                    <select
                        name="level_id"
                        id="filter_level"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                    >
                        <option value="">Tous les niveaux</option>
                        @foreach($levels as $lvl)
                            <option value="{{ $lvl->id }}" @selected(request('level_id', $filters['level_id'] ?? '') == $lvl->id)>
                                {{ $lvl->name }} ({{ $lvl->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Spécialité (IG) -->
                <div class="flex flex-col gap-1.5">
                    <label for="filter_specialty" class="text-[12.5px] font-medium text-slate-700">Spécialité (IG)</label>
                    <select
                        name="specialty"
                        id="filter_specialty"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                    >
                        <option value="">Toutes les spécialités</option>
                        @foreach($specialties as $sp)
                            <option value="{{ $sp }}" @selected(request('specialty', $filters['specialty'] ?? '') === $sp)>
                                {{ $sp }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Statut -->
                <div class="flex flex-col gap-1.5">
                    <label for="filter_status" class="text-[12.5px] font-medium text-slate-700">Statut</label>
                    <select
                        name="status"
                        id="filter_status"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                    >
                        <option value="">Tous les statuts</option>
                        <option value="{{ \App\Models\DeliberationPv::STATUS_SOUMIS }}" @selected(request('status', $filters['status'] ?? '') === \App\Models\DeliberationPv::STATUS_SOUMIS)>
                            Soumis
                        </option>
                        <option value="{{ \App\Models\DeliberationPv::STATUS_ARCHIVE }}" @selected(request('status', $filters['status'] ?? '') === \App\Models\DeliberationPv::STATUS_ARCHIVE)>
                            Archivé
                        </option>
                    </select>
                </div>

                <!-- Actions de filtre -->
                <div class="flex items-end justify-start sm:justify-end gap-2.5">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-1.5 bg-[#1438B8] hover:bg-[#102E99] text-white font-semibold text-[13px] h-10 px-4 rounded-lg transition-colors cursor-pointer shadow-2xs"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span>Filtrer</span>
                    </button>

                    <a
                        href="{{ route('pvs.index') }}"
                        class="inline-flex items-center justify-center h-10 px-4 bg-[#E5E7EB]/80 hover:bg-[#E5E7EB] text-slate-700 font-medium text-[13px] rounded-lg transition-colors"
                    >
                        Réinitialiser
                    </a>
                </div>
            </form>
        </section>

        <!-- Liste Des Procès-Verbaux Card -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <h2 class="text-[16px] font-bold text-slate-900">Liste Des Procès-Verbaux</h2>
                <span class="text-[12px] text-slate-500">
                    Page {{ $pvs->currentPage() }} sur {{ max($pvs->lastPage(), 1) }}
                    @if($activeFiltersCount > 0)
                        • <span class="text-[#1438B8] font-medium">{{ $activeFiltersCount }} filtre(s) actif(s)</span>
                    @endif
                </span>
            </div>

            <div class="w-full overflow-x-auto mt-2" tabindex="0" role="region" aria-label="Tableau des procès-verbaux">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[12px] font-semibold text-slate-700">
                            <th class="py-3.5 pr-4" scope="col">Classe</th>
                            <th class="py-3.5 px-3" scope="col">Filière</th>
                            <th class="py-3.5 px-3" scope="col">Spécialité</th>
                            <th class="py-3.5 px-3" scope="col">Année académique</th>
                            <th class="py-3.5 px-3" scope="col">Niveau</th>
                            <th class="py-3.5 px-3" scope="col">Date de délibération</th>
                            <th class="py-3.5 px-3" scope="col">Scan</th>
                            <th class="py-3.5 px-3" scope="col">Statut</th>
                            <th class="py-3.5 pl-3 text-right" scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                        @forelse($pvs as $pv)
                            @php
                                $isPdf = str_contains((string) $pv->file_type, 'pdf');
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <!-- Classe -->
                                <td class="py-3.5 pr-4">
                                    <a
                                        href="{{ route('pvs.show', $pv) }}"
                                        class="font-semibold text-slate-900 hover:text-[#1438B8] transition-colors block"
                                    >
                                        {{ $pv->class_name }}
                                    </a>
                                    @if($pv->file_name)
                                        <span class="block text-[11.5px] text-slate-400 truncate max-w-[180px]" title="{{ $pv->file_name }}">
                                            {{ $pv->file_name }}
                                        </span>
                                    @endif
                                </td>

                                <!-- Filière -->
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <span class="text-slate-800">{{ $pv->program?->name ?? '—' }}</span>
                                </td>

                                <!-- Spécialité -->
                                <td class="py-3.5 px-3 whitespace-nowrap text-slate-600">
                                    {{ $pv->specialty ?? '—' }}
                                </td>

                                <!-- Année académique -->
                                <td class="py-3.5 px-3 whitespace-nowrap text-slate-600">
                                    {{ $pv->academicYear?->label ?? '—' }}
                                </td>

                                <!-- Niveau -->
                                <td class="py-3.5 px-3 whitespace-nowrap text-slate-600">
                                    {{ $pv->level?->name ?? $pv->level?->code ?? '—' }}
                                </td>

                                <!-- Date de délibération -->
                                <td class="py-3.5 px-3 whitespace-nowrap text-slate-600">
                                    {{ $pv->deliberation_date ? $pv->deliberation_date->format('d/m/Y') : '—' }}
                                </td>

                                <!-- Scan -->
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    @if($isPdf)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11.5px] font-semibold bg-[#FFE4E6] text-[#E11D48]">
                                            PDF
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11.5px] font-semibold bg-[#E0F2FE] text-[#0284C7]">
                                            Image
                                        </span>
                                    @endif
                                </td>

                                <!-- Statut -->
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <x-pv-status-badge :status="$pv->status" />
                                </td>

                                <!-- Actions -->
                                <td class="py-3.5 pl-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5 justify-end">
                                        <a
                                            href="{{ route('pvs.file', $pv) }}"
                                            target="_blank"
                                            class="px-3 py-1 rounded-full border border-slate-300 hover:border-slate-400 text-[12px] font-medium text-slate-700 hover:text-slate-900 transition-colors"
                                            title="Ouvrir directement dans le navigateur"
                                        >
                                            Ouvrir
                                        </a>

                                        <a
                                            href="{{ route('pvs.show', $pv) }}"
                                            class="px-3 py-1 rounded-full border border-sky-300 hover:bg-sky-50 text-[12px] font-medium text-sky-600 transition-colors"
                                        >
                                            Voir
                                        </a>

                                        @can('update', $pv)
                                            <a
                                                href="{{ route('pvs.edit', $pv) }}"
                                                class="px-3 py-1 rounded-full border border-indigo-200 hover:bg-indigo-50 text-[12px] font-medium text-[#1438B8] transition-colors"
                                                title="Modifier ce PV"
                                            >
                                                Modifier
                                            </a>
                                        @endcan

                                        @can('archive', $pv)
                                            <form
                                                method="POST"
                                                action="{{ route('pvs.archive', $pv) }}"
                                                class="inline"
                                                onsubmit="return confirm('Confirmez-vous l\'archivage définitif du PV {{ $pv->class_name }} ?');"
                                            >
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="px-3 py-1 rounded-full border border-emerald-300 hover:bg-emerald-50 text-[12px] font-medium text-emerald-700 transition-colors cursor-pointer"
                                                    title="Archiver ce PV"
                                                >
                                                    Archiver
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-8">
                                    <x-empty-state
                                        title="Aucun procès-verbal trouvé"
                                        message="Aucun enregistrement ne correspond à vos filtres actuels. Modifiez vos critères de recherche ou réinitialisez les filtres."
                                        :actionUrl="route('pvs.index')"
                                        actionText="Effacer tous les filtres"
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pvs->hasPages())
                <div class="mt-5 pt-4 border-t border-slate-100">
                    {{ $pvs->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
