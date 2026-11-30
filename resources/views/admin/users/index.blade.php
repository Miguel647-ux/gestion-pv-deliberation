<x-app-layout>
    <div class="w-full space-y-6">
        <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6">
            <!-- Header inside card -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div>
                    <h1 class="text-[20px] font-bold text-slate-900 tracking-tight">
                        Comptes utilisateurs
                    </h1>
                    <p class="text-[13px] text-slate-500 mt-0.5">
                        Liste institutionnelle des accès autorisés et affectation des filières ({{ count($users) }} comptes).
                    </p>
                </div>

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#EEF2FF] text-[#1438B8] text-[12px] font-medium self-start sm:self-auto">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span>Registre en lecture seule</span>
                </span>
            </div>

            <!-- Users Table -->
            <div class="w-full overflow-x-auto mt-2">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[12px] font-semibold text-slate-700">
                            <th class="py-3.5 pr-4" scope="col">Nom complet</th>
                            <th class="py-3.5 px-4" scope="col">Adresse e-mail</th>
                            <th class="py-3.5 px-4" scope="col">Rôle</th>
                            <th class="py-3.5 px-4" scope="col">Filière assignée</th>
                            <th class="py-3.5 pl-4 text-right" scope="col">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[13.5px]">
                        @forelse($users as $user)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 pr-4 font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $user->name }}
                                </td>
                                <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $user->email }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($user->isDa())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#EEF2FF] text-[#1438B8]">
                                            Directeur Académique
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#E0F2FE] text-[#0369A1]">
                                            Chef de filière
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-700 whitespace-nowrap">
                                    @if($user->program)
                                        <span class="font-medium">{{ $user->program->name }}</span>
                                        <span class="text-[12px] text-slate-400">({{ $user->program->code }})</span>
                                    @else
                                        <span class="text-slate-400 italic">Toutes filières (Global)</span>
                                    @endif
                                </td>
                                <td class="py-4 pl-4 text-right whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#A7F3D0]/60 text-[#065F46]">
                                        Actif
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[13px] text-slate-400 italic">
                                    Aucun utilisateur répertorié.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
