<x-app-layout>
    <div class="w-full space-y-6">
        <!-- Top Header & Live Filter Card -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6">
            <div class="mb-5">
                <h1 class="text-[20px] font-bold text-slate-900 tracking-tight">
                    Journal des actions
                </h1>
                <p class="text-[13px] text-slate-500 mt-0.5">
                    Audit et traçabilité des ajouts, modifications, consultations, archivages et suppressions de procès-verbaux.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <div class="lg:col-span-6 flex flex-col gap-1.5">
                    <label for="log_search" class="text-[12.5px] font-medium text-slate-700">Utilisateur ou description</label>
                    <input
                        type="text"
                        id="log_search"
                        placeholder="Ex. L3 IG-ARI A ou nom d'utilisateur"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors"
                    >
                </div>

                <div class="lg:col-span-3 flex flex-col gap-1.5">
                    <label for="log_action_filter" class="text-[12.5px] font-medium text-slate-700">Action</label>
                    <select
                        id="log_action_filter"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                    >
                        <option value="">Toutes</option>
                        <option value="ajout">Ajout / Soumission</option>
                        <option value="consultation">Consultation</option>
                        <option value="modification">Modification</option>
                        <option value="archivage">Archivage</option>
                        <option value="suppression">Suppression</option>
                    </select>
                </div>

                <div class="lg:col-span-3 flex items-center gap-2.5 lg:justify-end">
                    <button
                        type="button"
                        id="log_filter_btn"
                        class="inline-flex items-center justify-center bg-[#1438B8] hover:bg-[#102E99] text-white font-semibold text-[13px] h-10 px-5 rounded-lg transition-colors cursor-pointer shadow-2xs"
                    >
                        Filtrer
                    </button>
                    <button
                        type="button"
                        id="log_reset_btn"
                        title="Réinitialiser les filtres"
                        aria-label="Réinitialiser les filtres"
                        class="inline-flex items-center justify-center h-10 w-10 bg-[#E5E7EB]/80 hover:bg-[#E5E7EB] text-slate-700 rounded-lg transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </section>

        <!-- Historique d'activité Table Card -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <h2 class="text-[16px] font-bold text-slate-900">Historique d'activité</h2>
                <span class="text-[12.5px] font-medium text-slate-500">
                    {{ $logs->total() }} {{ $logs->total() > 1 ? 'entrées' : 'entrée' }}
                    • Page {{ $logs->currentPage() }} sur {{ max($logs->lastPage(), 1) }}
                </span>
            </div>

            <div class="w-full overflow-x-auto mt-2">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[12px] font-semibold text-slate-700">
                            <th class="py-3.5 pr-4 w-44" scope="col">Date et heure</th>
                            <th class="py-3.5 px-4 w-48" scope="col">Utilisateur</th>
                            <th class="py-3.5 px-4 w-36" scope="col">Action</th>
                            <th class="py-3.5 pl-4" scope="col">Description</th>
                        </tr>
                    </thead>
                    <tbody id="logs-table-body" class="divide-y divide-slate-100 text-[13px] text-slate-700">
                        @forelse($logs as $log)
                            @php
                                $actionLabels = [
                                    'created' => 'Ajout',
                                    'submitted' => 'Ajout',
                                    'updated' => 'Modification',
                                    'archived' => 'Archivage',
                                    'viewed' => 'Consultation',
                                    'deleted' => 'Suppression',
                                ];
                                $actionKeys = [
                                    'created' => 'ajout',
                                    'submitted' => 'ajout',
                                    'updated' => 'modification',
                                    'archived' => 'archivage',
                                    'viewed' => 'consultation',
                                    'deleted' => 'suppression',
                                ];
                                $actionClass = match($log->action) {
                                    'created', 'submitted' => 'bg-[#A7F3D0]/60 text-[#065F46]',
                                    'viewed' => 'bg-[#E0F2FE] text-[#0369A1]',
                                    'updated' => 'bg-[#FDE68A]/70 text-[#92400E]',
                                    'archived' => 'bg-[#EEF2FF] text-[#1438B8]',
                                    'deleted' => 'bg-[#FFE4E6] text-[#E11D48]',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                                $label = $actionLabels[$log->action] ?? ucfirst($log->action);
                                $filterKey = $actionKeys[$log->action] ?? strtolower((string) $log->action);
                            @endphp
                            <tr
                                class="odd:bg-white even:bg-[#F4F5FA]/70 hover:bg-slate-100/70 transition-colors log-row"
                                data-action="{{ $filterKey }}"
                                data-search="{{ mb_strtolower(($log->user?->name ?? 'Système') . ' ' . ($log->details ?? '')) }}"
                            >
                                <td class="py-3.5 pr-4 text-slate-500 whitespace-nowrap">
                                    {{ $log->created_at ? $log->created_at->format('d/m/Y H:i:s') : '—' }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $log->user?->name ?? 'Système' }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[12px] font-medium {{ $actionClass }}">
                                        {{ $label }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4 text-slate-600">
                                    {{ $log->details ?? 'Opération effectuée' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-[13px] text-slate-400 italic">
                                    Aucun événement répertorié dans le journal d'audit.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($logs->hasPages())
                <div class="mt-5 pt-4 border-t border-slate-100">
                    {{ $logs->links() }}
                </div>
            @endif
        </section>
    </div>

    <script>
        (function () {
            const searchInput = document.getElementById('log_search');
            const actionSelect = document.getElementById('log_action_filter');
            const filterBtn = document.getElementById('log_filter_btn');
            const resetBtn = document.getElementById('log_reset_btn');
            const rows = document.querySelectorAll('.log-row');

            function applyLogFilters() {
                const query = (searchInput?.value || '').trim().toLowerCase();
                const action = (actionSelect?.value || '').trim().toLowerCase();

                rows.forEach((row) => {
                    const rowText = row.getAttribute('data-search') || '';
                    const rowAction = row.getAttribute('data-action') || '';
                    const matchesText = !query || rowText.includes(query);
                    const matchesAction = !action || rowAction === action;
                    row.style.display = matchesText && matchesAction ? '' : 'none';
                });
            }

            filterBtn?.addEventListener('click', applyLogFilters);
            searchInput?.addEventListener('input', applyLogFilters);
            actionSelect?.addEventListener('change', applyLogFilters);
            resetBtn?.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                if (actionSelect) actionSelect.value = '';
                applyLogFilters();
            });
        })();
    </script>
</x-app-layout>
