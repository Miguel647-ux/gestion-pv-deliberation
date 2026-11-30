<x-app-layout>
    <div class="w-full space-y-6">
        <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6">
            <!-- Header inside card -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div>
                    <h1 class="text-[20px] font-bold text-slate-900 tracking-tight">
                        Années académiques
                    </h1>
                    <p class="text-[13px] text-slate-500 mt-0.5">
                        Référentiel des années universitaires pour le classement des PV.
                    </p>
                </div>

                <a
                    href="{{ route('admin.years.create') }}"
                    class="inline-flex items-center gap-2 bg-[#1438B8] hover:bg-[#102E99] text-white font-semibold text-[13px] px-4 py-2.5 rounded-lg transition-colors shadow-2xs self-start sm:self-auto"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Ajouter une année</span>
                </a>
            </div>

            <!-- Academic Years Table -->
            <div class="w-full overflow-x-auto mt-2">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[12px] font-semibold text-slate-700">
                            <th class="py-3.5 pr-4" scope="col">Année</th>
                            <th class="py-3.5 px-4" scope="col">Statut</th>
                            <th class="py-3.5 px-4" scope="col">Nombre de PV</th>
                            <th class="py-3.5 px-4" scope="col">Période</th>
                            <th class="py-3.5 pl-4 text-right" scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[13.5px]">
                        @forelse($years as $year)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <!-- Label -->
                                <td class="py-4 pr-4 font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $year->label }}
                                </td>

                                <!-- Status -->
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($year->is_active)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#A7F3D0]/60 text-[#065F46]">
                                            Année courante
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#E0F2FE] text-[#0369A1]">
                                            Clôturée
                                        </span>
                                    @endif
                                </td>

                                <!-- PV Count -->
                                <td class="py-4 px-4 text-slate-700 whitespace-nowrap">
                                    {{ $year->deliberation_pvs_count ?? 0 }} PV
                                </td>

                                <!-- Period -->
                                <td class="py-4 px-4 text-slate-500 text-[12.5px] whitespace-nowrap">
                                    {{ $year->starts_on ? $year->starts_on->format('d/m/Y') : '—' }}
                                    —
                                    {{ $year->ends_on ? $year->ends_on->format('d/m/Y') : '—' }}
                                </td>

                                <!-- Action -->
                                <td class="py-4 pl-4 text-right whitespace-nowrap">
                                    <a
                                        href="{{ route('admin.years.edit', $year) }}"
                                        class="inline-flex items-center px-3.5 py-1 rounded-full border border-slate-300 hover:border-slate-400 text-[12px] font-medium text-slate-700 hover:text-slate-900 transition-colors"
                                    >
                                        Modifier
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[13px] text-slate-400 italic">
                                    Aucune année académique enregistrée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
