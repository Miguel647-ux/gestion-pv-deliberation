<x-app-layout>
    <div class="w-full space-y-6">
        <!-- Back Navigation & Title Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('pvs.index') }}"
                    class="inline-flex items-center gap-1.5 text-[13px] font-medium text-slate-500 hover:text-[#1438B8] transition-colors shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Retour</span>
                </a>

                <span class="text-slate-300">/</span>

                <h1 class="text-[22px] sm:text-[26px] text-slate-900 tracking-tight font-bold">
                    {{ $pv->class_name }}
                </h1>

                <x-pv-status-badge :status="$pv->status" />
            </div>

            <!-- Action Buttons Toolbar -->
            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ route('pvs.file', $pv) }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#1438B8] hover:bg-[#102E99] text-white font-semibold text-[13px] transition-colors shadow-2xs"
                    title="Ouvrir le document dans un nouvel onglet en plein écran"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    <span>Ouvrir en plein écran</span>
                </a>

                @can('update', $pv)
                    <a
                        href="{{ route('pvs.edit', $pv) }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[13px] font-medium text-slate-700 bg-white border border-slate-300 hover:border-slate-400 transition-colors"
                    >
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>Modifier</span>
                    </a>
                @endcan

                @can('archive', $pv)
                    <form
                        method="POST"
                        action="{{ route('pvs.archive', $pv) }}"
                        class="inline"
                        onsubmit="return confirm('Confirmez-vous l\'archivage définitif de ce PV ? Cette action est irréversible.');"
                    >
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[13px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-300 hover:bg-emerald-100 transition-colors cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                            </svg>
                            <span>Archiver</span>
                        </button>
                    </form>
                @endcan

                @can('delete', $pv)
                    <form
                        method="POST"
                        action="{{ route('pvs.destroy', $pv) }}"
                        class="inline"
                        onsubmit="return confirm('Confirmez-vous la suppression de ce procès-verbal ?');"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[13px] font-medium text-red-600 bg-white border border-red-200 hover:bg-red-50 transition-colors cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Supprimer</span>
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        <!-- Metadata Summary Card -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-5">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 text-[13px]">
                <div>
                    <span class="text-[11.5px] font-medium text-slate-400 block">Filière</span>
                    <span class="text-slate-900 font-semibold block truncate mt-0.5" title="{{ $pv->program?->name }}">
                        {{ $pv->program?->name }} ({{ $pv->program?->code }})
                    </span>
                </div>

                <div>
                    <span class="text-[11.5px] font-medium text-slate-400 block">Niveau</span>
                    <span class="text-slate-900 font-semibold block mt-0.5">
                        {{ $pv->level?->name }} ({{ $pv->level?->code }})
                        @if($pv->specialty)
                            <span class="text-[#1438B8]">({{ $pv->specialty }})</span>
                        @endif
                    </span>
                </div>

                <div>
                    <span class="text-[11.5px] font-medium text-slate-400 block">Année académique</span>
                    <span class="text-slate-900 font-semibold block mt-0.5">
                        {{ $pv->academicYear?->label ?? '—' }}
                    </span>
                </div>

                <div>
                    <span class="text-[11.5px] font-medium text-slate-400 block">Date délibération</span>
                    <span class="text-slate-900 font-semibold block mt-0.5">
                        {{ $pv->deliberation_date ? $pv->deliberation_date->format('d/m/Y') : '—' }}
                    </span>
                </div>

                <div>
                    <span class="text-[11.5px] font-medium text-slate-400 block">Fichier scanné</span>
                    <span class="text-slate-900 font-semibold block truncate mt-0.5" title="{{ $pv->file_name }}">
                        {{ $pv->file_name }}
                    </span>
                    <span class="text-[11px] text-slate-500">
                        {{ $pv->file_size > 1048576 ? round($pv->file_size / 1048576, 2) . ' Mo' : round($pv->file_size / 1024, 1) . ' Ko' }}
                    </span>
                </div>

                <div>
                    <span class="text-[11.5px] font-medium text-slate-400 block">Enregistré par</span>
                    <span class="text-slate-900 font-semibold block truncate mt-0.5">
                        {{ $pv->creator?->name ?? 'Système' }}
                    </span>
                    <span class="text-[11px] text-slate-500">
                        Le {{ $pv->created_at->format('d/m/Y') }}
                    </span>
                </div>
            </div>
        </section>

        <!-- Full-Width Document Viewer Card -->
        <section class="w-full bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-4 flex flex-col">
            <div class="flex items-center justify-between px-2 pb-3 border-b border-slate-100 text-[13px] mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#1438B8]"></span>
                    <span class="font-semibold text-slate-900">Visualisation du procès-verbal officiel</span>
                </div>
                <a
                    href="{{ route('pvs.file', $pv) }}"
                    target="_blank"
                    class="text-[#1438B8] hover:underline font-medium text-[12.5px] inline-flex items-center gap-1"
                >
                    <span>Ouvrir dans un nouvel onglet</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </a>
            </div>

            <div class="w-full">
                @if(str_contains($pv->file_type, 'pdf'))
                    <iframe
                        src="{{ route('pvs.file', $pv) }}"
                        class="w-full h-[900px] rounded-xl border border-slate-200"
                        title="Document complet du PV {{ $pv->class_name }}"
                    >
                        Votre navigateur ne prend pas en charge l'affichage PDF direct.
                        <a href="{{ route('pvs.file', $pv) }}" target="_blank" class="text-[#1438B8] underline font-medium">
                            Cliquez ici pour ouvrir le document dans votre navigateur.
                        </a>
                    </iframe>
                @else
                    <div class="p-6 flex items-center justify-center bg-slate-50 min-h-[600px] rounded-xl">
                        <img
                            src="{{ route('pvs.file', $pv) }}"
                            alt="Document {{ $pv->class_name }}"
                            class="max-w-full h-auto max-h-[900px] object-contain rounded-lg border border-slate-200 shadow-xs"
                        >
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-app-layout>
