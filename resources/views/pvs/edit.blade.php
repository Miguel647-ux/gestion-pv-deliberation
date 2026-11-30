<x-app-layout>
    <div class="max-w-[900px] mx-auto w-full space-y-6">
        <!-- Back Navigation & Header -->
        <div>
            <a
                href="{{ route('pvs.show', $pv) }}"
                class="inline-flex items-center gap-1.5 text-[13px] font-medium text-slate-500 hover:text-[#1438B8] transition-colors mb-2"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Retour au PV</span>
            </a>
            <h1 class="text-[22px] font-bold text-slate-900 tracking-tight">
                Modifier le procès-verbal
            </h1>
            <p class="text-[13px] text-slate-500 mt-0.5">
                Mise à jour des métadonnées ou remplacement du fichier scanné pour la classe {{ $pv->class_name }}.
            </p>
        </div>

        <!-- Global Errors -->
        @if ($errors->any())
            <div class="p-4 bg-red-50 text-red-800 border border-red-200 rounded-2xl text-[13px]">
                <div class="font-semibold mb-1">Veuillez corriger les erreurs ci-dessous :</div>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('pvs.update', $pv) }}"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6 space-y-5">
                <!-- Class Name -->
                <div class="flex flex-col gap-1.5">
                    <label for="class_name" class="text-[13px] font-medium text-slate-700">
                        Nom de la classe <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="class_name"
                        id="class_name"
                        required
                        value="{{ old('class_name', $pv->class_name) }}"
                        placeholder="Ex. L3 IG-ARI A"
                        class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors"
                    >
                    <x-input-error :messages="$errors->get('class_name')" class="mt-1" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                    <!-- Academic Year -->
                    <div class="flex flex-col gap-1.5">
                        <label for="academic_year_id" class="text-[13px] font-medium text-slate-700">
                            Année académique <span class="text-red-500">*</span>
                        </label>
                        <select
                            name="academic_year_id"
                            id="academic_year_id"
                            required
                            class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                        >
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" @selected(old('academic_year_id', $pv->academic_year_id) == $year->id)>
                                    {{ $year->label }} @if($year->is_active)(Active)@endif
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('academic_year_id')" class="mt-1" />
                    </div>

                    <!-- Program -->
                    <div class="flex flex-col gap-1.5">
                        <label for="program_id" class="text-[13px] font-medium text-slate-700">
                            Filière <span class="text-red-500">*</span>
                        </label>
                        @if(Auth::user()->isDa())
                            <select
                                name="program_id"
                                id="program_id"
                                required
                                class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                            >
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}" @selected(old('program_id', $pv->program_id) == $prog->id) data-code="{{ $prog->code }}">
                                        {{ $prog->name }} ({{ $prog->code }})
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <div class="h-10 px-3 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 text-[13px] flex items-center">
                                <span class="font-medium">{{ $pv->program?->name }} ({{ $pv->program?->code }})</span>
                            </div>
                            <input type="hidden" id="program_id" value="{{ $pv->program_id }}" data-code="{{ $pv->program?->code }}">
                        @endif
                        <x-input-error :messages="$errors->get('program_id')" class="mt-1" />
                    </div>

                    <!-- Level -->
                    <div class="flex flex-col gap-1.5">
                        <label for="level_id" class="text-[13px] font-medium text-slate-700">
                            Niveau <span class="text-red-500">*</span>
                        </label>
                        <select
                            name="level_id"
                            id="level_id"
                            required
                            class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                        >
                            @foreach($levels as $lvl)
                                <option value="{{ $lvl->id }}" @selected(old('level_id', $pv->level_id) == $lvl->id) data-code="{{ $lvl->code }}">
                                    {{ $lvl->name }} ({{ $lvl->code }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('level_id')" class="mt-1" />
                    </div>


                    <!-- Deliberation Date -->
                    <div class="flex flex-col gap-1.5">
                        <label for="deliberation_date" class="text-[13px] font-medium text-slate-700">
                            Date de délibération <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="date"
                            name="deliberation_date"
                            id="deliberation_date"
                            required
                            value="{{ old('deliberation_date', $pv->deliberation_date ? $pv->deliberation_date->format('Y-m-d') : '') }}"
                            class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                        >
                        <x-input-error :messages="$errors->get('deliberation_date')" class="mt-1" />
                    </div>

                    <!-- Specialty -->
                    <div class="flex flex-col gap-1.5" id="specialty-wrapper" style="display:none;">
                        <label for="specialty" class="text-[13px] font-medium text-slate-700">
                            Spécialité <span class="text-[12px] text-slate-400 font-normal">(Optionnelle / IG L3)</span>
                        </label>
                        <select
                            name="specialty"
                            id="specialty"
                            class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                        >
                            <option value="">Aucune spécialité (tronc commun)</option>
                            @foreach($specialties as $sp)
                                <option value="{{ $sp }}" @selected(old('specialty', $pv->specialty) === $sp)>{{ $sp }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('specialty')" class="mt-1" />
                    </div>
                </div>

                <!-- Replace File Field -->
                <div class="pt-4 border-t border-slate-100">
                    <label class="text-[13px] font-medium text-slate-700 block mb-1.5">
                        Fichier du procès-verbal
                    </label>
                    <div class="text-[13px] text-slate-600 mb-3 flex flex-wrap items-center gap-2">
                        <span>Fichier actuel :</span>
                        <span class="font-semibold text-slate-900">{{ $pv->file_name }}</span>
                        <a href="{{ route('pvs.file', $pv) }}" target="_blank" class="text-[#1438B8] hover:underline text-[12px] font-medium">(Consulter)</a>
                    </div>
                    <input
                        type="file"
                        name="file"
                        id="file"
                        accept=".pdf,.png,.jpg,.jpeg"
                        class="w-full text-[13px] text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-[12.5px] file:font-semibold file:bg-[#EEF2FF] file:text-[#1438B8] hover:file:bg-[#1438B8] hover:file:text-white file:cursor-pointer transition-colors"
                    >
                    <p class="text-[12px] text-slate-400 mt-1.5">Laissez vide pour conserver le document existant. Formats : PDF, JPG, PNG (Max 5 Mo).</p>
                    <x-input-error :messages="$errors->get('file')" class="mt-1" />
                </div>
            </section>

            <!-- Submit action bar -->
            <div class="flex items-center justify-end gap-3">
                <a
                    href="{{ route('pvs.show', $pv) }}"
                    class="px-5 py-2.5 bg-[#E5E7EB]/80 hover:bg-[#E5E7EB] text-slate-700 font-medium text-[13px] rounded-lg transition-colors"
                >
                    Annuler
                </a>
                <button
                    type="submit"
                    class="px-6 py-2.5 bg-[#1438B8] hover:bg-[#102E99] text-white font-semibold text-[13px] rounded-lg inline-flex items-center gap-2 transition-colors cursor-pointer shadow-2xs"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Mettre à jour le PV</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        function getSelectedCode(el) {
            if (!el) return '';
            if (el.tagName === 'SELECT') {
                return el.options[el.selectedIndex]?.getAttribute('data-code') || '';
            }
            return el.getAttribute('data-code') || '';
        }

        function toggleSpecialtyVisibility() {
            const programEl = document.getElementById('program_id');
            const levelEl = document.getElementById('level_id');
            const wrapper = document.getElementById('specialty-wrapper');
            const specialtySelect = document.getElementById('specialty');

            if (!wrapper) return;

            const programCode = getSelectedCode(programEl);
            const levelCode = getSelectedCode(levelEl);
            const isIgL3 = programCode === 'IG' && levelCode === 'L3';

            wrapper.style.display = isIgL3 ? '' : 'none';
            if (!isIgL3 && specialtySelect) {
                specialtySelect.value = '';
            }
        }

        document.getElementById('program_id')?.addEventListener('change', toggleSpecialtyVisibility);
        document.getElementById('level_id')?.addEventListener('change', toggleSpecialtyVisibility);

        toggleSpecialtyVisibility();
    </script>
</x-app-layout>
