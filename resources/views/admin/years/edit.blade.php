<x-app-layout>
    <div class="max-w-[700px] mx-auto w-full space-y-6">
        <!-- Back Navigation & Header -->
        <div>
            <a
                href="{{ route('admin.years.index') }}"
                class="inline-flex items-center gap-1.5 text-[13px] font-medium text-slate-500 hover:text-[#1438B8] transition-colors mb-2"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Retour aux années académiques</span>
            </a>
            <h1 class="text-[22px] font-bold text-slate-900 tracking-tight">
                Modifier l'année académique
            </h1>
            <p class="text-[13px] text-slate-500 mt-0.5">
                Mise à jour des dates ou du statut pour la session {{ $year->label }}.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.years.update', $year) }}" class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6 space-y-5">
            @csrf
            @method('PUT')

            <!-- Label -->
            <div class="flex flex-col gap-1.5">
                <label for="label" class="text-[13px] font-medium text-slate-700">
                    Libellé de la session <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    name="label"
                    id="label"
                    required
                    maxlength="20"
                    value="{{ old('label', $year->label) }}"
                    placeholder="Ex. 2025-2026"
                    class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors"
                >
                <p class="text-[12px] text-slate-400">Format attendu : AAAA-AAAA (ex. 2025-2026).</p>
                <x-input-error :messages="$errors->get('label')" class="mt-1" />
            </div>

            <!-- Dates grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="starts_on" class="text-[13px] font-medium text-slate-700">
                        Date de début <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        name="starts_on"
                        id="starts_on"
                        required
                        value="{{ old('starts_on', $year->starts_on ? $year->starts_on->format('Y-m-d') : '') }}"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                    >
                    <x-input-error :messages="$errors->get('starts_on')" class="mt-1" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="ends_on" class="text-[13px] font-medium text-slate-700">
                        Date de fin <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        name="ends_on"
                        id="ends_on"
                        required
                        value="{{ old('ends_on', $year->ends_on ? $year->ends_on->format('Y-m-d') : '') }}"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                    >
                    <x-input-error :messages="$errors->get('ends_on')" class="mt-1" />
                </div>
            </div>

            <!-- Is Active / Current -->
            <div class="pt-1">
                <input type="hidden" name="is_active" value="0">
                <label for="is_active" class="inline-flex items-start gap-2.5 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        @checked(old('is_active', $year->is_active))
                        class="mt-0.5 rounded border-slate-300 text-[#1438B8] focus:ring-[#1438B8]"
                    >
                    <div>
                        <span class="text-[13px] text-slate-900 font-medium block">Définir comme année académique courante</span>
                        <span class="text-[12px] text-slate-500 block">
                            Si cochée, cette session deviendra la période active par défaut et désactivera les autres années.
                        </span>
                    </div>
                </label>
                <x-input-error :messages="$errors->get('is_active')" class="mt-1" />
            </div>

            <!-- Submit bar -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a
                    href="{{ route('admin.years.index') }}"
                    class="px-5 py-2.5 bg-[#E5E7EB]/80 hover:bg-[#E5E7EB] text-slate-700 font-medium text-[13px] rounded-lg transition-colors"
                >
                    Annuler
                </a>
                <button
                    type="submit"
                    class="px-6 py-2.5 bg-[#1438B8] hover:bg-[#102E99] text-white font-semibold text-[13px] rounded-lg transition-colors cursor-pointer shadow-2xs"
                >
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
